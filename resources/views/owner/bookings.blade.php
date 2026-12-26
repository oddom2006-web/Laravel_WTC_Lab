@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Bookings for my property</h2>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>#</th><th>Customer</th><th>Room</th><th>Check in</th><th>Check out</th><th>Guests</th><th>Total</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->user->name }}<br><small>{{ $booking->user->email }}</small></td>
                    <td>{{ $booking->roomType->title }} - {{ $booking->room->title }}</td>
                    <td>{{ $booking->check_in->format('d M Y') }}</td>
                    <td>{{ $booking->check_out->format('d M Y') }}</td>
                    <td>{{ $booking->adults }} + {{ $booking->children }}</td>
                    <td>${{ number_format($booking->total_price, 2) }}</td>
                    <td>{{ ucfirst($booking->status->value) }}</td>
                    <td class="text-nowrap">
                        @if ($booking->status === \App\Enums\BookingStatus::Pending)
                            <form method="POST" action="{{ route('owner.bookings.update', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <button name="status" value="approved" class="btn btn-sm btn-success">Approve</button>
                                <button name="status" value="declined" class="btn btn-sm btn-danger">Decline</button>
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
