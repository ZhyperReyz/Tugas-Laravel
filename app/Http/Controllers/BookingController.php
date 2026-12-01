<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Show booking form for an event.
     */
    public function create(Request $request): View
    {
        $eventId = (int) $request->route('event');
        $event = Event::findOrFail($eventId);

        return view('events.show', compact('event'));
    }

    /**
     * Store a new booking.
     */
    public function store(Request $request): RedirectResponse
    {
        $eventId = (int) $request->route('event');
        $event = Event::findOrFail($eventId);
        $available = $event->remainingQuota();

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $available],
        ], [
            'quantity.max' => 'Stok tiket tersisa hanya ' . $available . '.',
        ]);

        $quantity = (int) $validated['quantity'];

        $bookingCode = $this->generateBookingCode();

        $booking = DB::transaction(function () use ($event, $quantity, $bookingCode, $validated) {
            $event->decrement('quota', $quantity);

            return Booking::create([
                'event_id' => $event->id,
                'booking_code' => $bookingCode,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'quantity' => $quantity,
                'total_price' => $event->price * $quantity,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('bookings.show', $booking->id);
    }

    /**
     * Display booking detail (customer-facing).
     */
    public function show(string $id): View
    {
        $booking = Booking::with('event')->findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Display all bookings (admin sederhana).
     */
    public function indexAdmin(): View
    {
        $bookings = Booking::with('event')->latest()->paginate(20);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Generate unique booking code BK-XXXXXX.
     */
    private function generateBookingCode(): string
    {
        do {
            $code = 'BK-' . strtoupper(Str::random(6));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }
}
