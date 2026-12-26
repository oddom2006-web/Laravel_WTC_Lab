@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">My Bookings</h2>
    <a href="{{ route('pages.rooms') }}" class="btn btn-primary mb-3">+ Book a room</a>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>#</th><th>Room</th><th>Check in</th><th>Check out</th><th>Guests</th><th>Total</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    
                    <td>{{ $booking->roomType->title }} - {{ $booking->room->title }}</td>
                    <td>{{ $booking->check_in->format('d M Y') }}</td>
                    <td>{{ $booking->check_out->format('d M Y') }}</td>
                    <td>{{ $booking->adults }} + {{ $booking->children }}</td>
                    <td>${{ number_format($booking->total_price, 2) }}</td>
                    <td>{{ ucfirst($booking->status->value) }}</td>
                    <td>
                        @if ($booking->canBeCancelled())
                            <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Cancel this booking?')">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-danger">Cancel</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted">No bookings yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
