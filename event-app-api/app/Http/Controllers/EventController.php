<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\Event;
use App\Models\Booking;
use App\Models\EventTicketTier;

class EventController extends Controller
{
    /**
     * Helper to format an event's endDate and startDate to full ISO 8601 strings
     * so mobile apps parse the true event end timestamp instead of midnight.
     */
    private function formatEventDates($event)
    {
        $isObject = is_object($event);
        $startDate = $isObject ? ($event->startDate ?? null) : ($event['startDate'] ?? null);
        $endDate = $isObject ? ($event->endDate ?? null) : ($event['endDate'] ?? null);
        $startTime = $isObject ? ($event->startTime ?? null) : ($event['startTime'] ?? null);
        $endTime = $isObject ? ($event->endTime ?? null) : ($event['endTime'] ?? null);

        // Fallback end date to start date if empty
        $effectiveEndDate = !empty($endDate) ? $endDate : $startDate;

        // If endDate is just 'YYYY-MM-DD', combine with endTime (or end of day 23:59:59)
        if (!empty($effectiveEndDate) && strlen(trim($effectiveEndDate)) === 10) {
            $formattedEndTime = !empty($endTime) ? (strlen(trim($endTime)) === 5 ? trim($endTime) . ':00' : trim($endTime)) : '23:59:59';
            $fullEndString = trim($effectiveEndDate) . ' ' . $formattedEndTime;
            if ($isObject) {
                $event->endDate = $fullEndString;
            } else {
                $event['endDate'] = $fullEndString;
            }
        }

        // Also ensure startDate has start time if it was just 'YYYY-MM-DD'
        if (!empty($startDate) && strlen(trim($startDate)) === 10 && !empty($startTime)) {
            $formattedStartTime = strlen(trim($startTime)) === 5 ? trim($startTime) . ':00' : trim($startTime);
            $fullStartString = trim($startDate) . ' ' . $formattedStartTime;
            if ($isObject) {
                $event->startDate = $fullStartString;
            } else {
                $event['startDate'] = $fullStartString;
            }
        }

        return $event;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'eventTitle' => 'required|string|max:500',
            'startDate' => 'required|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
            'startTime' => 'required|date_format:H:i',
            'endTime' => 'required|date_format:H:i',
            'description' => 'required|string|max:1000',
            'category' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:50',
            'state' => 'nullable|string|max:100',
            'eventImage' => 'required|image|max:5120',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'live_stream_url' => 'nullable|url|max:500',
            'eventPrice' => 'nullable|numeric|min:0',
        ]);

        // Validate live stream URL if provided
        if ($request->has('live_stream_url') && $request->live_stream_url) {
            $liveStreamValidation = $this->validateLiveStreamUrl($request->live_stream_url);
            if (!$liveStreamValidation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid live stream URL',
                    'errors' => ['live_stream_url' => [$liveStreamValidation['message']]]
                ], 400);
            }
        }

        // Enforce compulsory PayPal connection for organizers
        $hasPayPal = DB::table('organizer_paypal_accounts')
            ->join('organizers', 'organizer_paypal_accounts.organizerId', '=', 'organizers.organizerId')
            ->where('organizers.userId', $request->user()->userId)
            ->where('organizer_paypal_accounts.status', 'connected')
            ->exists();

        if (!$hasPayPal) {
            return response()->json([
                'success' => false,
                'message' => 'Please connect your PayPal account in Profile -> About before creating events.',
            ], 403);
        }

        $path = $request->file('eventImage')->store('events', 'public');

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        if (($latitude === null || $latitude === '') || ($longitude === null || $longitude === '')) {
            $coords = $this->geocodeAddress(
                $validated['address'],
                $validated['city'],
                $request->input('state')
            );
            if ($coords) {
                $latitude = (string) $coords['lat'];
                $longitude = (string) $coords['lon'];
            }
        }

        $eventId = DB::table('events')->insertGetId([
            'userId' => $request->user()->userId,
            'eventTitle' => $validated['eventTitle'],
            'startDate' => $validated['startDate'],
            'endDate' => $validated['endDate'],
            'startTime' => $validated['startTime'],
            'endTime' => $validated['endTime'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $request->input('state'),
            'eventImage' => "/storage/public/$path",
            'latitude' => $latitude,
            'longitude' => $longitude,
            'live_stream_url' => $request->input('live_stream_url'),
            'eventPrice' => $request->input('eventPrice'),
            'isActive' => 1,
            'addDate' => now(),
            'editDate' => now(),
        ]);

        return response()->json(['message' => 'Event created successfully.', 'eventId' => $eventId]);
    }

    public function index(Request $request)
{
    try {
        // Validate the search input
        $validated = $request->validate([
            'name' => 'sometimes|string|max:100'
        ]);

        $query = DB::table('events')
            ->where('isActive', 1)
            ->orderByRaw('
                CASE
                    WHEN isPromoted = 1 AND promotionEndDate >= NOW() THEN 0
                    ELSE 1
                END ASC,
                startDate ASC
            ');

        // Name filter (case-insensitive search)
        if ($request->filled('name')) {
            $query->where('eventTitle', 'like', '%'.$validated['name'].'%');
        }

        // Filter out events from blocked users (Guideline 1.2)
        $blockedIds = $this->getBlockedUserIds($request);
        if (!empty($blockedIds)) {
            $query->whereNotIn('userId', $blockedIds);
        }

        $events = $query->get([
            'eventId',
            'eventTitle',
            'startDate',
            'endDate',
            'startTime',
            'endTime',
            'eventPrice',
            'description',
            'category',
            'address',
            'city',
            'state',
            'eventImage',
            'latitude',
            'longitude',
            'isPromoted',
            'promotionStartDate',
            'promotionEndDate',
            'promotionPackage'
        ]);

        // Filter out expired promotions - set isPromoted to false if promotionEndDate has passed
        $now = now();
        $events = $events->map(function ($event) use ($now) {
            if ($event->isPromoted && $event->promotionEndDate) {
                $endDate = \Carbon\Carbon::parse($event->promotionEndDate);
                if ($endDate->isPast()) {
                    $event->isPromoted = 0;
                }
            }
            return $this->formatEventDates($event);
        });

        return response()->json([
            'success' => true,
            'data' => $events,
            'message' => 'Events retrieved successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch events',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function myEvents(Request $request)
    {
        $userId = $request->user()->userId;

        $events = DB::table('events')
            ->where('userId', $userId)
            ->where('isActive', 1)
            ->get()
            ->map(function ($event) {
                return $this->formatEventDates($event);
            });

        return response()->json($events);
    }

    /**
     * Get timeline events - events from users the current user follows
     * Similar to social media feed: shows events from followed users
     */
    public function getTimelineEvents(Request $request)
    {
        try {
            $userId = $request->user()->userId;

            // Get list of user IDs that the current user follows
            $followingIds = DB::table('follows')
                ->where('follower_id', $userId)
                ->pluck('followee_id')
                ->toArray();

            // Debug logging
            Log::info('Timeline Events Request', [
                'user_id' => $userId,
                'following_count' => count($followingIds),
                'following_ids' => $followingIds
            ]);

            // If user is not following anyone, return empty array
            if (empty($followingIds)) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Follow users to see their events in your timeline'
                ]);
            }

            // Exclude blocked users (Guideline 1.2)
            $blockedIds = DB::table('blocked_users')
                ->where('blocker_id', $userId)
                ->pluck('blocked_id')
                ->toArray();
            $filteredFollowingIds = array_diff($followingIds, $blockedIds);
            if (empty($filteredFollowingIds)) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Follow users to see their events in your timeline'
                ]);
            }

            // Get events from followed users with user information (like social media feed)
            // Use whereDate for proper date comparison (ignores time)
            $events = DB::table('events')
                ->join('mstuser', 'events.userId', '=', 'mstuser.userId')
                ->whereIn('events.userId', $filteredFollowingIds)
                ->where('events.isActive', 1)
                ->whereDate('events.startDate', '>=', now()->toDateString()) // Only upcoming events (including today)
                ->orderByRaw('
                    CASE
                        WHEN events.isPromoted = 1 AND events.promotionEndDate >= NOW() THEN 0
                        ELSE 1
                    END ASC,
                    events.startDate ASC
                ')
                ->select([
                    'events.eventId',
                    'events.userId',
                    'events.eventTitle',
                    'events.startDate',
                    'events.endDate',
                    'events.startTime',
                    'events.endTime',
                    'events.eventPrice',
                    'events.description',
                    'events.category',
                    'events.address',
                    'events.city',
                    'events.state',
                    'events.eventImage',
                    'events.latitude',
                    'events.longitude',
                    'events.isPromoted',
                    'events.promotionStartDate',
                    'events.promotionEndDate',
                    'events.promotionPackage',
                    'events.addDate',
                    'mstuser.name as userName',
                    'mstuser.profileImageUrl as userProfileImage'
                ])
                ->get();

            // Filter out expired promotions - set isPromoted to false if promotionEndDate has passed
            $now = now();
            $events = $events->map(function ($event) use ($now) {
                if ($event->isPromoted && $event->promotionEndDate) {
                    $endDate = \Carbon\Carbon::parse($event->promotionEndDate);
                    if ($endDate->isPast()) {
                        $event->isPromoted = 0;
                    }
                }
                return $this->formatEventDates($event);
            });

            // Debug logging
            Log::info('Timeline Events Found', [
                'user_id' => $userId,
                'events_count' => $events->count(),
                'event_ids' => $events->pluck('eventId')->toArray()
            ]);

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => 'Timeline events retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch timeline events',
                'error' => $e->getMessage()
            ], 500);
        }
    }

   public function show(Request $request, $id)
{
    $event = DB::table('events')->where('eventId', $id)->first();

    if (!$event) {
        return response()->json(['error' => 'Event not found.'], 404);
    }

    // Get current user ID (null for guests)
    $user = $request->user();
    $userId = $user?->userId;

    // For guests: no booking, not organizer, no live stream access
    $isBooked = false;
    $isOrganizer = false;
    $hasLiveStreamAccess = false;

    if ($userId) {
        // Check booking status for this user and event
        $isBooked = DB::table('booking')
            ->where('eventId', $id)
            ->where('userId', $userId)
            ->where('status', 'confirmed')
            ->exists();

        // Check if user is the organizer
        $isOrganizer = $event->userId == $userId;

        // Check if user has access to live stream
        $hasLiveStreamAccess = $isOrganizer || $isBooked;
    }

    // Check if the organizer has connected PayPal
    $isOrganizerPayPalConnected = DB::table('organizer_paypal_accounts')
        ->join('organizers', 'organizer_paypal_accounts.organizerId', '=', 'organizers.organizerId')
        ->where('organizers.userId', $event->userId)
        ->where('organizer_paypal_accounts.status', 'connected')
        ->exists();

    // Convert event object to array
    $eventArray = (array) $this->formatEventDates($event);
    $eventArray['isBooked'] = $isBooked;
    $eventArray['isOrganizer'] = $isOrganizer;
    $eventArray['hasLiveStreamAccess'] = $hasLiveStreamAccess;
    $eventArray['isOrganizerPayPalConnected'] = $isOrganizerPayPalConnected;

    // ── Append active ticket tiers ───────────────────────────────────────────
    $tiers = EventTicketTier::where('eventId', $id)
        ->where('isActive', 1)
        ->orderBy('sortOrder')
        ->get()
        ->map(function ($tier) {
            $available = $tier->quantityCap !== null
                ? max(0, $tier->quantityCap - $tier->quantitySold)
                : null;
            return [
                'tierId'       => $tier->tierId,
                'tierName'     => $tier->tierName,
                'price'        => (float) $tier->price,
                'description'  => $tier->description,
                'quantityCap'  => $tier->quantityCap,
                'quantitySold' => $tier->quantitySold,
                'available'    => $available,
                'isSoldOut'    => $tier->quantityCap !== null && $tier->quantitySold >= $tier->quantityCap,
            ];
        });
    $eventArray['ticket_tiers'] = $tiers;

    // Only include live stream URL if user has access
    if (!$hasLiveStreamAccess) {
        unset($eventArray['live_stream_url']);
    } else if ($event->live_stream_url) {
        // Add embed URL for live stream
        $eventArray['live_stream_embed_url'] = $this->getLiveStreamEmbedUrl($event->live_stream_url);
    }

    // Filter out expired promotions - set isPromoted to false if promotionEndDate has passed
    if ($eventArray['isPromoted'] && $eventArray['promotionEndDate']) {
        $endDate = \Carbon\Carbon::parse($eventArray['promotionEndDate']);
        if ($endDate->isPast()) {
            $eventArray['isPromoted'] = 0;
        }
    }

    return response()->json($eventArray);
}


    public function update(Request $request, $id)
    {
        $userId = $request->user()->userId;
        $event = DB::table('events')->where('eventId', $id)->first();

        if (!$event) {
            return response()->json(['error' => 'Event not found.'], 404);
        }

        if ($event->userId !== $userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'eventTitle' => 'sometimes|required|string|max:500',
            'startDate' => 'sometimes|required|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
            'startTime' => 'sometimes|required|date_format:H:i',
            'endTime' => 'sometimes|required|date_format:H:i',
            'description' => 'sometimes|required|string|max:1000',
            'category' => 'sometimes|required|string|max:50',
            'address' => 'sometimes|required|string|max:500',
            'city' => 'sometimes|required|string|max:50',
            'state' => 'nullable|string|max:100',
            'eventImage' => 'nullable|image|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'live_stream_url' => 'nullable|url|max:500',
            'eventPrice' => 'nullable|numeric|min:0',
        ]);

        // Validate live stream URL if provided
        if ($request->has('live_stream_url') && $request->live_stream_url) {
            $liveStreamValidation = $this->validateLiveStreamUrl($request->live_stream_url);
            if (!$liveStreamValidation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid live stream URL',
                    'errors' => ['live_stream_url' => [$liveStreamValidation['message']]]
                ], 400);
            }
        }

        $dataToUpdate = $validated;

        if ($request->hasFile('eventImage')) {
            if ($event->eventImage) {
                // Extract relative path from DB path: /storage/public/events/... -> events/...
                $oldImagePath = str_replace('/storage/public/', '', $event->eventImage);
                $oldImagePath = str_replace('/storage/', '', $oldImagePath);
                Storage::disk('public')->delete($oldImagePath);
            }
            $path = $request->file('eventImage')->store('events', 'public');
            $dataToUpdate['eventImage'] = "/storage/public/$path";
        }

        // Add live stream URL to update data
        if ($request->has('live_stream_url')) {
            $dataToUpdate['live_stream_url'] = $request->input('live_stream_url');
        }

        if ($request->has('eventPrice')) {
            $dataToUpdate['eventPrice'] = $request->input('eventPrice');
        }

        // State (nullable) - allow updating to empty
        if ($request->has('state')) {
            $dataToUpdate['state'] = $request->input('state');
        }

        // Geocode address if latitude/longitude not provided
        $lat = $dataToUpdate['latitude'] ?? $request->input('latitude');
        $lon = $dataToUpdate['longitude'] ?? $request->input('longitude');
        if (empty($lat) || empty($lon)) {
            $coords = $this->geocodeAddress(
                $dataToUpdate['address'] ?? $event->address,
                $dataToUpdate['city'] ?? $event->city,
                $dataToUpdate['state'] ?? $event->state ?? ''
            );
            if ($coords) {
                $dataToUpdate['latitude'] = (string) $coords['lat'];
                $dataToUpdate['longitude'] = (string) $coords['lon'];
            }
        }

        $dataToUpdate['editDate'] = now();

        DB::table('events')->where('eventId', $id)->update($dataToUpdate);

        return response()->json(['message' => 'Event updated successfully.']);
    }

    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->userId;
        $event = DB::table('events')->where('eventId', $id)->first();

        if (!$event) {
            return response()->json(['error' => 'Event not found.'], 404);
        }

        if ($event->userId !== $userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check for existing bookings
        $hasBookings = DB::table('booking')->where('eventId', $id)->exists();
        if ($hasBookings) {
            return response()->json(['error' => 'Cannot delete an event that has bookings.'], 400);
        }

        // Delete dependent records first to avoid foreign key constraint errors
        DB::table('event_ticket_tiers')->where('eventId', $id)->delete();
        DB::table('payment_qr_codes')->where('eventId', $id)->delete();
        DB::table('event_invites')->where('eventId', $id)->delete();

        // Finally, delete the event
        DB::table('events')->where('eventId', $id)->delete();

        return response()->json(['message' => 'Event deleted successfully.']);
    }

    private function validateLiveStreamUrl($url)
    {
        // Check if URL is valid
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return [
                'valid' => false,
                'message' => 'Invalid URL format'
            ];
        }

        // Check if URL is from YouTube or Facebook
        $youtubePattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/';
        $facebookPattern = '/facebook\.com/';

        if (preg_match($youtubePattern, $url) || preg_match($facebookPattern, $url)) {
            return [
                'valid' => true,
                'message' => 'Valid live stream URL'
            ];
        }

        return [
            'valid' => false,
            'message' => 'Live stream URL must be from YouTube or Facebook'
        ];
    }

    private function getLiveStreamEmbedUrl($url)
    {
        if (!$url) {
            return null;
        }

        // YouTube URL conversion
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            $videoId = $this->extractYouTubeVideoId($url);
            if ($videoId) {
                return "https://www.youtube.com/embed/{$videoId}";
            }
        }

        // Facebook Live URL conversion
        if (strpos($url, 'facebook.com') !== false) {
            return $url; // Facebook URLs can be used directly
        }

        return null;
    }

    private function extractYouTubeVideoId($url)
    {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/';
        preg_match($pattern, $url, $matches);
        return isset($matches[1]) ? $matches[1] : null;
    }

    /**
     * Geocode address + city + state to latitude/longitude using OpenStreetMap Nominatim.
     * Returns ['lat' => float, 'lon' => float] or null on failure.
     */
    private function geocodeAddress(?string $address, ?string $city, ?string $state): ?array
    {
        $parts = array_filter([trim((string) $address), trim((string) $city), trim((string) $state)]);
        if (empty($parts)) {
            return null;
        }
        $query = implode(', ', $parts);
        try {
            $response = Http::withHeaders(['User-Agent' => 'EventGoApp/1.0 (https://eventgo-live.com)'])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'json',
                    'limit' => 1,
                ]);
            if (!$response->successful()) {
                return null;
            }
            $data = $response->json();
            if (empty($data) || !isset($data[0]['lat']) || !isset($data[0]['lon'])) {
                return null;
            }
            return [
                'lat' => (float) $data[0]['lat'],
                'lon' => (float) $data[0]['lon'],
            ];
        } catch (\Throwable $e) {
            Log::warning('Geocode failed: ' . $e->getMessage());
            return null;
        }
    }

    /** Get blocked user IDs for optional auth (Guideline 1.2) */
    private function getBlockedUserIds(Request $request): array
    {
        $token = $request->bearerToken();
        if (!$token) {
            return [];
        }
        $accessToken = PersonalAccessToken::findToken($token);
        if (!$accessToken) {
            return [];
        }
        $user = $accessToken->tokenable;
        if (!$user) {
            return [];
        }
        return DB::table('blocked_users')
            ->where('blocker_id', $user->userId)
            ->pluck('blocked_id')
            ->toArray();
    }
}
