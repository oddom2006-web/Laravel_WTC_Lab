<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Mail\BookingMail;
use App\Models\Booking;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with(['roomType', 'room'])->latest('id')->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(RoomType $roomType)
    {
        return view('bookings.create', compact('roomType'));
    }

    public function store(Request $request, RoomType $roomType)
    {
        $data = $request->validate([
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'adults' => ['sometimes', 'integer', 'between:1,3'],
            'children' => ['sometimes', 'integer', 'between:0,3'],
        ]);

        $booking = DB::transaction(function () use ($request, $roomType, $data) {
            // Lock the room type so two people cannot take the last room at once.
            RoomType::whereKey($roomType->id)->lockForUpdate()->first();

            $room = $roomType->availableRooms($data['check_in'], $data['check_out'])->first();

            if (! $room) {
                return null;
            }

            $nights = (int) date_diff(date_create($data['check_in']), date_create($data['check_out']))->days;

            return Booking::create([
                ...$data,
                'user_id' => $request->user()->id,
                'room_type_id' => $roomType->id,
                'room_id' => $room->id,
                'total_price' => $nights * $roomType->price,
                'status' => BookingStatus::Pending,
            ]);
        });

        // Success = N: go back to the booking form.
        if (! $booking) {
            return back()->withInput()->with('error', 'Sorry, no room is free for those dates.');
        }

        // Success = Y: the booking is saved, now send the emails.
        $this->send($booking->user, new BookingMail($booking, 'Your room is booked', 'We received your booking. The property owner will approve or decline it.'));

        // If the room type has no owner yet, tell the admins instead.
        $owners = $roomType->owner ? [$roomType->owner] : User::where('role', UserRole::Admin)->get();

        foreach ($owners as $owner) {
            $this->send($owner, new BookingMail($booking, 'New booking', 'A customer made a new booking. Please approve or decline it.'));
        }

        return redirect()->route('bookings.index')->with('success', 'Booking saved.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        // The status condition stops a double click from cancelling (and emailing) twice.
        $cancelled = $booking->canBeCancelled() && Booking::whereKey($booking->id)
            ->where('status', $booking->status)
            ->update(['status' => BookingStatus::Cancelled]);

        if (! $cancelled) {
            return back()->with('error', 'This booking can no longer be cancelled.');
        }

        $booking->refresh();

        $recipients = User::where('role', UserRole::Admin)->get();

        if ($booking->roomType->owner) {
            $recipients->push($booking->roomType->owner);
        }

        foreach ($recipients as $recipient) {
            $this->send($recipient, new BookingMail($booking, 'Booking cancelled', 'The customer cancelled this booking.'));
        }

        return back()->with('success', 'Booking cancelled.');
    }

    private function send(User $to, BookingMail $mail): void
    {
        // A mail server problem is logged, but does not break the booking.
        rescue(fn () => Mail::to($to)->send($mail));
    }
}
