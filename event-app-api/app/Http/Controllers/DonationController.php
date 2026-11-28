<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Square\SquareClient;
use Square\Environments;
use Square\Types\Money;
use Square\Payments\Requests\CreatePaymentRequest;
use Square\Customers\Requests\CreateCustomerRequest;
use Square\Cards\Requests\CreateCardRequest;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    const PROCESSING_FEE_PERCENT = 2.9;
    const FIXED_PROCESSING_FEE = 0.30;

    private $squareClient;

    /**
     * Get or initialize SquareClient (lazy initialization)
     */
    private function getSquareClient()
    {
        if ($this->squareClient === null) {
            // Use config() with fallbacks for better compatibility with cached configurations
            $accessToken = config('square.access_token', '') ?: env('SQUARE_ACCESS_TOKEN', '') ?: env('SQUARE_TOKEN', '');
            $environment = config('square.environment', '') ?: env('SQUARE_ENVIRONMENT', 'sandbox');

            if (empty($accessToken)) {
                throw new \Exception('Square access token not configured. Please set SQUARE_ACCESS_TOKEN or SQUARE_TOKEN in your .env file.');
            }

            $this->squareClient = new SquareClient(
                token: $accessToken,
                options: [
                    'baseUrl' => $environment === 'production'
                        ? Environments::Production->value
                        : Environments::Sandbox->value,
                ]
            );
        }

        return $this->squareClient;
    }

    // Create new ad
    public function createAd(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'imageUrl' => 'required|image|max:2048', // 2MB max
            'target_amount' => 'nullable|numeric|min:0'
        ]);

        $imagePath = $request->file('imageUrl')->store('ads', 'public');

        $adId = DB::table('donation')->insertGetId([
            'userId' => $request->user()->userId,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'imageUrl' => "/storage/public/$imagePath",
            'amount' => $validated['target_amount'] ?? 0,
            'isActive' => true,
            'addDate' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'ad_id' => $adId,
            'message' => 'Ad created successfully'
        ]);
    }

    // List boosted events (Ads section - only shows paid/boosted events)
    public function listAds()
    {
        // Get only active boosted events (isPromoted = 1 AND promotionEndDate > NOW())
        $boostedEvents = DB::table('events')
            ->where('isActive', 1)
            ->where('isPromoted', 1)
            ->where('promotionEndDate', '>', now())
            ->orderBy('promotionEndDate', 'asc') // Show events expiring soon first
            ->orderBy('startDate', 'asc')
            ->get([
                // Map event fields to match AdsModel format for Flutter app compatibility
                'eventId as donationId', // Map eventId to donationId for compatibility
                'userId',
                'eventTitle as title',
                'eventImage as imageUrl',
                'description',
                'eventPrice as amount',
                'city',
                DB::raw("NULL as state"), // Events don't have state field
                DB::raw("NULL as zipcode"), // Events don't have zipcode field
                'isActive',
                'addDate',
                'editDate as updated_at',
                // Include event-specific fields that might be useful
                'eventId',
                'startDate',
                'endDate',
                'startTime',
                'endTime',
                'category',
                'address',
                'latitude',
                'longitude',
                'isPromoted',
                'promotionStartDate',
                'promotionEndDate',
                'promotionPackage'
            ])
            ->map(function ($event) {
                $effectiveEndDate = !empty($event->endDate) ? $event->endDate : $event->startDate;
                if (!empty($effectiveEndDate) && strlen(trim($effectiveEndDate)) === 10) {
                    $endTime = !empty($event->endTime) ? (strlen(trim($event->endTime)) === 5 ? trim($event->endTime) . ':00' : trim($event->endTime)) : '23:59:59';
                    $event->endDate = trim($effectiveEndDate) . ' ' . $endTime;
                }
                if (!empty($event->startDate) && strlen(trim($event->startDate)) === 10 && !empty($event->startTime)) {
                    $startTime = strlen(trim($event->startTime)) === 5 ? trim($event->startTime) . ':00' : trim($event->startTime);
                    $event->startDate = trim($event->startDate) . ' ' . $startTime;
                }
                return $event;
            });

        return response()->json($boostedEvents);
    }

    // Process donation
    public function donate(Request $request, $donationId)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'payment_nonce' => 'required|string',
            'save_card' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 422);
        }

        return DB::transaction(function () use ($request, $donationId) {
            $donation = DB::table('donation')
                ->where('donationId', $donationId)
                ->where('isActive', 1)
                ->first();

            if (!$donation) {
                throw new \Exception('Donation campaign not found or inactive', 404);
            }

            // Calculate processing fees like BookingController
            $processingFee = ($request->amount * self::PROCESSING_FEE_PERCENT / 100) + self::FIXED_PROCESSING_FEE;
            $totalAmount = $request->amount + $processingFee;

            $paymentResponse = $this->processSquarePayment(
                $request->payment_nonce,
                $totalAmount,
                "Donation to: {$donation->title}",
                $request->user()->userId
            );

            if (!$paymentResponse->getPayment() || !$paymentResponse->getPayment()->getId()) {
                throw new \Exception('Invalid payment response from Square', 500);
            }

            // Record donation
            DB::table('donation_transactions')->insert([
                'donationId' => $donationId,
                'userId' => $request->user()->userId,
                'amount' => $request->amount,
                'processingFee' => $processingFee,
                'totalAmount' => $totalAmount,
                'squarePaymentId' => $paymentResponse->getPayment()->getId(),
                'created_at' => now()
            ]);

            // Save card if requested (same as BookingController)
            if ($request->save_card) {
                $this->saveCustomerCard($request->user()->userId, $request->payment_nonce);
            }

            return response()->json([
                'success' => true,
                'donation_id' => $donationId,
                'amount' => $request->amount,
                'processing_fee' => $processingFee,
                'total_charged' => $totalAmount,
                'transaction_id' => $paymentResponse->getPayment()->getId()
            ]);

        }, 3); // Same retry logic as BookingController
    }

    private function processSquarePayment($paymentNonce, $amount, $note, $customerId)
    {
        try {
            // Identical to BookingController's implementation
            if (!is_numeric($amount) || $amount <= 0) {
                throw new \InvalidArgumentException('Invalid payment amount');
            }

            $amountMoney = new Money();
            $amountMoney->setAmount((int)($amount * 100));
            $amountMoney->setCurrency('USD');

            $locationId = config('square.location_id', '') ?: env('SQUARE_LOCATION_ID', '');
            if (empty($locationId)) {
                throw new \RuntimeException('Square location ID missing');
            }

            $paymentRequest = new CreatePaymentRequest([
                'idempotencyKey' => Str::uuid()->toString(),
                'sourceId' => $paymentNonce,
                'amountMoney' => $amountMoney
            ]);
            $paymentRequest->setNote(substr($note, 0, 500));
            $paymentRequest->setCustomerId((string)$customerId);
            $paymentRequest->setAutocomplete(true);
            $paymentRequest->setLocationId($locationId);

            $paymentsApi = $this->getSquareClient()->payments;
        $response = $paymentsApi->create($paymentRequest);

            if ($response->getErrors()) {
                throw new \RuntimeException('Square payment failed: ' . json_encode($response->getErrors()));
            }

            return $response;

        } catch (\Exception $e) {
            Log::error('Donation Payment Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    private function saveCustomerCard($userId, $paymentNonce)
    {
        // Identical to BookingController's implementation
        try {
            $user = DB::table('mstuser')->where('userId', $userId)->first();
            if (!$user) {
                throw new \Exception("User not found");
            }

            $customerRequest = new CreateCustomerRequest([
                'reference_id' => (string)$userId,
                'email_address' => $user->email,
                'given_name' => $user->name,
                'idempotencyKey' => Str::uuid()->toString()
            ]);

            $customerResponse = $this->getSquareClient()->customers->create($customerRequest);
            $customerId = $customerResponse->getCustomer()->getId();

            $cardRequest = new CreateCardRequest([
                'idempotencyKey' => Str::uuid()->toString(),
                'sourceId' => $paymentNonce,
                'card' => [
                    'customer_id' => $customerId,
                    'cardholder_name' => $user->name
                ]
            ]);

            $cardResponse = $this->getSquareClient()->cards->create($cardRequest);

            DB::table('user_payment_methods')->insert([
                'userId' => $userId,
                'square_customer_id' => $customerId,
                'square_card_id' => $cardResponse->getCard()->getId(),
                'last_four' => $cardResponse->getCard()->getLast4(),
                'brand' => $cardResponse->getCard()->getCardBrand(),
                'exp_date' => $cardResponse->getCard()->getExpMonth().'/'.$cardResponse->getCard()->getExpYear(),
                'created_at' => now()
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Card save failed", [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    // Get ad details
    public function getAd($adId)
    {
        $ad = DB::table('donation')
            ->where('donationId', $adId)
            ->where('isActive', true)
            ->first();

        if (!$ad) {
            return response()->json(['error' => 'Ad not found'], 404);
        }

        $donations = DB::table('donation_transactions')
            ->where('donationId', $adId)
            ->sum('amount');

        return response()->json([
            'ad' => $ad,
            'total_raised' => $donations,
            'progress' => $ad->amount > 0 ? ($donations / $ad->amount) * 100 : 0
        ]);
    }
}
