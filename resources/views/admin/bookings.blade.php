@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">All bookings</h2>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>#</th><th>Customer</th><th>Room</th><th>Check in</th><th>Check out</th><th>Guests</th><th>Total</th><th>Status</th></tr>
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
                    
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted">No bookings yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

    <h3 class="mt-5 mb-3">Room type owners</h3>
    @foreach ($roomTypes as $roomType)
        <form method="POST" action="{{ route('admin.room-types.owner', $roomType) }}" class="row g-2 mb-2">
            @csrf
            @method('PATCH')
            <div class="col-md-4 col-form-label">{{ $roomType->title }}</div>
            <div class="col-md-4">
                <select name="owner_id" class="form-select">
                    <option value="">No owner</option>
                    @foreach ($owners as $owner)
                        <option value="{{ $owner->id }}" @selected($roomType->owner_id === $owner->id)>{{ $owner->name }} ({{ $owner->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary">Save</button></div>
        </form>
    @endforeach
</div>
@endsection
