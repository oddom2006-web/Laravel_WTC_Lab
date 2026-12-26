@php
    $thumbnail = $roomType->thumbnail;
    $imageUrl = str_starts_with($thumbnail, 'http') ? $thumbnail : asset(str_contains($thumbnail, '/') ? $thumbnail : 'theme/img/'.$thumbnail);
@endphp
<div class="col-lg-4 col-md-6">
    <div class="room-item shadow rounded overflow-hidden h-100">
        <div class="position-relative">
            <img class="img-fluid w-100" src="{{ $imageUrl }}" alt="{{ $roomType->title }}" style="height: 240px; object-fit: cover;">
            <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-4">${{ number_format($roomType->price, 2) }}/Night</small>
        </div>
        <div class="p-4 mt-2">
            <h5 class="mb-2">{{ $roomType->title }}</h5>
            <div class="mb-3">
                @for ($star = 0; $star < min(5, (int) $roomType->star); $star++)
                    <small class="fa fa-star text-primary"></small>
                @endfor
            </div>
            <p class="text-body mb-3">{{ $roomType->description ?: 'Enjoy a comfortable stay in this room.' }}</p>
            @isset($roomType->available_count)
                <p class="small text-muted">{{ $roomType->available_count }} room(s) free for your dates</p>
            @endisset
            @if (! auth()->check() || auth()->user()->hasRole(\App\Enums\UserRole::User))
                <a class="btn btn-sm btn-dark rounded py-2 px-4" href="{{ route('bookings.create', ['roomType' => $roomType, ...request()->only('check_in', 'check_out', 'adults', 'children')]) }}">Book Now</a>
            @endif
        </div>
    </div>
</div>
