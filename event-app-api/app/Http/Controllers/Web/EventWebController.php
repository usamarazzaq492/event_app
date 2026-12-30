<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class EventWebController extends Controller
{
    /**
     * Display a listing of events
     */
    public function index(Request $request)
    {
        $query = Event::query()
            ->where('startDate', '>=', now());

        // Apply keyword search filter if provided
        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('eventTitle', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('category', 'like', "%{$searchTerm}%")
                  ->orWhere('city', 'like', "%{$searchTerm}%")
                  ->orWhere('state', 'like', "%{$searchTerm}%");
            });
        }

        // Apply city filter if provided
        if ($request->filled('city')) {
            $city = $request->city;
            $query->where(function ($q) use ($city) {
                $q->where('city', 'like', "%{$city}%")
                  ->orWhere('state', 'like', "%{$city}%")
                  ->orWhere('address', 'like', "%{$city}%");
            });
        }

        // Apply category filter if provided
        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }

        // Apply date quick-filter if provided (today, weekend, month)
        if ($request->filled('date')) {
            $dateFilter = $request->date;
            if ($dateFilter === 'today') {
                $query->whereDate('startDate', today());
            } elseif ($dateFilter === 'weekend') {
                $startOfWeekend = now()->isWeekend() ? today() : now()->next(\Carbon\Carbon::FRIDAY)->startOfDay();
                $endOfWeekend = $startOfWeekend->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
                $query->whereBetween('startDate', [$startOfWeekend->toDateString(), $endOfWeekend->toDateString()]);
            } elseif ($dateFilter === 'month') {
                $query->whereBetween('startDate', [today()->toDateString(), now()->endOfMonth()->toDateString()]);
            }
        }

        // Apply price filter if provided (free, paid, under25, under50)
        if ($request->filled('price')) {
            $priceFilter = $request->price;
            if ($priceFilter === 'free') {
                $query->where(function ($q) {
                    $q->whereNull('eventPrice')->orWhere('eventPrice', '<=', 0);
                });
            } elseif ($priceFilter === 'paid') {
                $query->where('eventPrice', '>', 0);
            } elseif ($priceFilter === 'under25') {
                $query->where('eventPrice', '>', 0)->where('eventPrice', '<=', 25);
            } elseif ($priceFilter === 'under50') {
                $query->where('eventPrice', '>', 0)->where('eventPrice', '<=', 50);
            }
        }

        // Apply sort order
        $sort = $request->get('sort', 'featured');
        if ($sort === 'soonest') {
            $query->orderBy('startDate', 'asc')->orderBy('startTime', 'asc');
        } elseif ($sort === 'price_asc') {
            $query->orderByRaw('COALESCE(eventPrice, 0) asc')->orderBy('startDate', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw('COALESCE(eventPrice, 0) desc')->orderBy('startDate', 'asc');
        } else {
            // Default: promoted first, then soonest
            $query->orderByRaw('CASE WHEN isPromoted = 1 AND promotionEndDate > NOW() THEN 0 ELSE 1 END')
                  ->orderBy('startDate', 'asc');
        }

        $events = $query->paginate(12)->withQueryString();

        $savedEventIds = [];
        if (Auth::check()) {
            try {
                $savedEventIds = DB::table('saved_events')
                    ->where('userId', Auth::user()->userId)
                    ->pluck('eventId')
                    ->toArray();
            } catch (\Throwable $e) {
                $savedEventIds = [];
            }
        }

        return view('events.index', compact('events', 'savedEventIds'));
    }

    /**
     * Display the specified event
     */
    public function show($id)
    {
        $event = Event::with('user')->findOrFail((int)$id);

        // Check if user is authenticated and owns the event
        $isOwner = false;
        $promotionStatus = null;
        $qrCodes = collect([]);

        if (Auth::check()) {
            $user = Auth::user();
            // Ensure we're comparing the same types (integers)
            $isOwner = (int)$event->userId === (int)$user->userId;

            // Get promotion status if user owns the event
            if ($isOwner) {
                $isPromoted = $event->isPromoted == 1;
                $isActive = false;
                $daysRemaining = 0;

                if ($isPromoted && $event->promotionEndDate) {
                    $endDate = \Carbon\Carbon::parse($event->promotionEndDate);
                    $isActive = $endDate->isFuture();

                    if ($isActive) {
                        $daysRemaining = max(0, (int)ceil(now()->diffInDays($endDate, false)));
                    }
                }

                $promotionStatus = [
                    'isPromoted' => $isPromoted,
                    'isActive' => $isActive,
                    'package' => $event->promotionPackage,
                    'startDate' => $event->promotionStartDate,
                    'endDate' => $event->promotionEndDate,
                    'daysRemaining' => $daysRemaining,
                ];

                // Get active QR codes for this event
                $qrCodes = DB::table('payment_qr_codes')
                    ->where('eventId', $event->eventId)
                    ->where('isActive', true)
                    ->orderBy('created_at', 'desc')
                    ->get();
            }
        }

        $isSaved = false;
        if (Auth::check()) {
            try {
                $isSaved = DB::table('saved_events')
                    ->where('userId', Auth::user()->userId)
                    ->where('eventId', (int) $event->eventId)
                    ->exists();
            } catch (\Throwable $e) {
                $isSaved = false;
            }
        }

        $similarEvents = Event::query()
            ->where('eventId', '!=', $event->eventId)
            ->where('startDate', '>=', now())
            ->where(function ($q) use ($event) {
                $q->where('category', $event->category)
                  ->orWhere('city', $event->city);
            })
            ->orderBy('startDate', 'asc')
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'isOwner', 'promotionStatus', 'qrCodes', 'similarEvents', 'isSaved'));
    }

    /**
     * Download an .ics calendar file for the event
     */
    public function calendar($id)
    {
        $event = Event::findOrFail((int) $id);
        $start = \Carbon\Carbon::parse($event->startDate . ' ' . ($event->startTime ?: '09:00:00'));
        $end = \Carbon\Carbon::parse(($event->endDate ?: $event->startDate) . ' ' . ($event->endTime ?: '11:00:00'));

        $escape = fn ($str) => str_replace(["\\", ";", ",", "\n", "\r"], ["\\\\", "\\;", "\\,", "\\n", ""], (string) $str);
        $location = trim(($event->address ? $event->address . ', ' : '') . ($event->city ?? ''));

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//EventGo//EventGo Live//EN',
            'BEGIN:VEVENT',
            'UID:eventgo-' . $event->eventId . '@eventgo-live.com',
            'DTSTAMP:' . now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:' . $start->utc()->format('Ymd\THis\Z'),
            'DTEND:' . $end->utc()->format('Ymd\THis\Z'),
            'SUMMARY:' . $escape($event->eventTitle),
            'DESCRIPTION:' . $escape(\Illuminate\Support\Str::limit(strip_tags($event->description ?? ''), 400)),
            'LOCATION:' . $escape($location),
            'URL:' . route('events.show', $event->eventId),
            'END:VEVENT',
            'END:VCALENDAR',
        ]);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="eventgo-' . $event->eventId . '.ics"',
        ]);
    }

    /**
     * Show the form for creating a new event
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Search events
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Toggle save/bookmark on an event
     */
    public function toggleSave(Request $request, $id)
    {
        $userId = Auth::user()->userId;
        $eventId = (int) $id;

        $exists = DB::table('saved_events')
            ->where('userId', $userId)
            ->where('eventId', $eventId)
            ->exists();

        if ($exists) {
            DB::table('saved_events')
                ->where('userId', $userId)
                ->where('eventId', $eventId)
                ->delete();
            $saved = false;
        } else {
            DB::table('saved_events')->insert([
                'userId' => $userId,
                'eventId' => $eventId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $saved = true;
        }

        if ($request->expectsJson()) {
            return response()->json(['saved' => $saved]);
        }

        return back()->with('success', $saved ? 'Event saved!' : 'Event removed from saved.');
    }

    /**
     * Store a newly created event
     */
    public function store(Request $request)
    {
        $request->validate([
            'eventTitle' => 'required|string|max:255|min:5',
            'description' => 'required|string|min:50',
            'category' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'startDate' => 'required|date|after_or_equal:today',
            'endDate' => 'required|date|after_or_equal:startDate',
            'startTime' => 'required',
            'endTime' => 'required',
            'address' => 'required|string|max:500',
            'eventImage' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'live_stream_url' => 'nullable|url|max:500',
        ], [
            'eventTitle.min' => 'Event title must be at least 5 characters long.',
            'description.min' => 'Event description must be at least 50 characters long.',
            'startDate.after_or_equal' => 'Start date must be today or later.',
            'endDate.after_or_equal' => 'End date must be on or after start date.',
            'eventImage.required' => 'Event image is required.',
            'eventImage.image' => 'File must be a valid image.',
            'eventImage.mimes' => 'Image must be in JPEG, PNG, JPG, or GIF format.',
            'eventImage.max' => 'Image size cannot exceed 2MB.',
        ]);

        try {
            $user = Auth::user();

            // Handle image upload - match API controller format
            $path = $request->file('eventImage')->store('events', 'public');
            $imageUrl = "/storage/public/$path";

            // Create event
            $event = Event::create([
                'userId' => $user->userId,
                'eventTitle' => $request->eventTitle,
                'description' => $request->description,
                'category' => $request->category,
                'city' => $request->city,
                'state' => $request->state,
                'startDate' => $request->startDate,
                'endDate' => $request->endDate,
                'startTime' => $request->startTime,
                'endTime' => $request->endTime,
                'address' => $request->address,
                'eventImage' => $imageUrl,
                'live_stream_url' => $request->live_stream_url,
                'isActive' => 1,
                'addDate' => now(),
            ]);

            return redirect()->route('events.show', $event->eventId)
                ->with('success', '🎉 Event created successfully! Your event is now live and ready for bookings.');

        } catch (\Exception $e) {
            // Log the error
            Log::error('Event creation failed: ' . $e->getMessage());

            return back()->withErrors(['error' => 'Failed to create event. Please try again.'])->withInput();
        }
    }

    /**
     * Show the form for editing an event
     */
    public function edit($id)
    {
        $event = Event::findOrFail((int)$id);

        // Check if user is authenticated and owns the event
        if (!Auth::check()) {
            return redirect()->guest(route('login'))->with('error', 'Please login to edit events.');
        }

        if ((int)$event->userId !== (int)Auth::user()->userId) {
            return redirect()->route('events.show', $id)
                ->with('error', 'You are not authorized to edit this event.');
        }

        return view('events.edit', compact('event'));
    }

    /**
     * Update an event
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail((int)$id);

        // Verify user is organizer
        if (!Auth::check() || (int)$event->userId !== (int)Auth::user()->userId) {
            return redirect()->route('events.show', $id)
                ->with('error', 'You are not authorized to update this event.');
        }

        $request->validate([
            'eventTitle' => 'required|string|max:255|min:5',
            'description' => 'required|string|min:50',
            'category' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
            'startTime' => 'required',
            'endTime' => 'required',
            'address' => 'required|string|max:500',
            'eventImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'live_stream_url' => 'nullable|url|max:500',
        ], [
            'eventTitle.min' => 'Event title must be at least 5 characters long.',
            'description.min' => 'Event description must be at least 50 characters long.',
            'endDate.after_or_equal' => 'End date must be on or after start date.',
            'eventImage.image' => 'File must be a valid image.',
            'eventImage.mimes' => 'Image must be in JPEG, PNG, JPG, or GIF format.',
            'eventImage.max' => 'Image size cannot exceed 2MB.',
        ]);

        try {
            $dataToUpdate = [
                'eventTitle' => $request->eventTitle,
                'description' => $request->description,
                'category' => $request->category,
                'city' => $request->city,
                'state' => $request->state,
                'startDate' => $request->startDate,
                'endDate' => $request->endDate,
                'startTime' => $request->startTime,
                'endTime' => $request->endTime,
                'address' => $request->address,
                'live_stream_url' => $request->live_stream_url,
                'editDate' => now(),
            ];

            // Handle image upload if new image provided - match API controller format
            if ($request->hasFile('eventImage')) {
                // Delete old image if exists - extract relative path from DB path
                if ($event->eventImage) {
                    // Handle both path formats: /storage/public/events/... or /storage/events/...
                    $oldImagePath = str_replace('/storage/public/', '', $event->eventImage);
                    $oldImagePath = str_replace('/storage/', '', $oldImagePath);
                    if (Storage::disk('public')->exists($oldImagePath)) {
                        Storage::disk('public')->delete($oldImagePath);
                    }
                }

                $path = $request->file('eventImage')->store('events', 'public');
                $dataToUpdate['eventImage'] = "/storage/public/$path";
            }

            $event->update($dataToUpdate);

            return redirect()->route('events.show', $event->eventId)
                ->with('success', '🎉 Event updated successfully!');

        } catch (\Exception $e) {
            Log::error('Event update failed: ' . $e->getMessage());

            return back()->withErrors(['error' => 'Failed to update event. Please try again.'])->withInput();
        }
    }

    /**
     * Book an event
     */
    public function book(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
            'ticket_type' => 'required|string',
        ]);

        $event = Event::findOrFail((int)$id);

        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->guest(route('login'))->with('error', 'Please login to book this event.');
        }

        // Prevent event owners from booking their own events
        if (Auth::check() && (int)$event->userId === (int)Auth::user()->userId) {
            return redirect()->route('events.show', $id)
                ->with('error', 'You cannot book your own event.');
        }

        // Redirect to Square payment page
        return redirect()->route('square.payment', $id)->with([
            'quantity' => $request->quantity,
            'ticket_type' => $request->ticket_type
        ]);
    }
}

