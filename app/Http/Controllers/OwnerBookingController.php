<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Mail\BookingMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class OwnerBookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'roomType', 'room'])
            ->whereHas('roomType', fn ($query) => $query->where('owner_id', $request->user()->id))
            ->latest('id')
            ->get();

        return view('owner.bookings', compact('bookings'));
    }

    public function update(Request $request, Booking $booking)
    {
        abort_unless($booking->roomType->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in([BookingStatus::Approved->value, BookingStatus::Declined->value])],
        ]);

        // Only a pending booking can be approved or declined.
        $updated = Booking::whereKey($booking->id)
            ->where('status', BookingStatus::Pending)
            ->update(['status' => $data['status']]);

        if (! $updated) {
            return back()->with('error', 'This booking is no longer pending.');
        }

        $booking->refresh();
        $status = $booking->status->value;

        rescue(fn () => Mail::to($booking->user)->send(
            new BookingMail($booking, "Booking {$status}", "The property owner {$status} your booking.")
        ));

        return back()->with('success', "Booking {$status}.");
    }
}
