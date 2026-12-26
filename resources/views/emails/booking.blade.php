<h2>{{ $title }}</h2>
<p>{{ $intro }}</p>
<ul>
    <li>Booking: #{{ $booking->id }}</li>
    <li>Customer: {{ $booking->user->name }} ({{ $booking->user->email }})</li>
    <li>Room: {{ $booking->roomType->title }} - {{ $booking->room->title }}</li>
    <li>Check in: {{ $booking->check_in->format('d M Y') }}</li>
    <li>Check out: {{ $booking->check_out->format('d M Y') }}</li>
    <li>Guests: {{ $booking->adults }} adult(s), {{ $booking->children }} child(ren)</li>
    <li>Total: ${{ number_format($booking->total_price, 2) }}</li>
    <li>Status: {{ ucfirst($booking->status->value) }}</li>
</ul>
