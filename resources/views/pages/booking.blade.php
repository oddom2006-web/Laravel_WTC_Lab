@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">Book a Room</h2>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @elseif (! request()->filled('check_in'))
        <p class="text-center text-muted">Choose your dates above to see free rooms, or pick a room below.</p>
    @endif

    <div class="row g-4">
        @forelse ($roomTypes as $roomType)
            @include('partials.room-card')
        @empty
            <p class="text-center text-muted">No rooms are free. Please try other dates.</p>
        @endforelse
    </div>
</div>
@endsection
