@extends('layouts.app')

@section('header')
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('theme/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Our Rooms</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center text-uppercase">
                <li class="breadcrumb-item"><a href="{{ route('pages.home') }}">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Rooms</li>
            </ol></nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Our Rooms</h6>
            <h1 class="mb-5">Explore Our <span class="text-primary text-uppercase">Rooms</span></h1>
        </div>

        @if ($roomTypes->isNotEmpty())
            <div class="row g-4">
                @foreach ($roomTypes as $roomType)
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ ($loop->index % 3) * 0.2 }}s">
                        <div class="room-item shadow rounded overflow-hidden h-100">
                            <div class="position-relative">
                                @php
                                    $thumbnail = $roomType->thumbnail;
                                    $imageUrl = $thumbnail && (str_starts_with($thumbnail, 'http://') || str_starts_with($thumbnail, 'https://'))
                                        ? $thumbnail
                                        : asset($thumbnail
                                            ? (str_contains($thumbnail, '/') ? $thumbnail : 'theme/img/' . $thumbnail)
                                            : 'theme/img/room-' . (($loop->index % 3) + 1) . '.jpg');
                                @endphp
                                <img class="img-fluid w-100" src="{{ $imageUrl }}" alt="{{ $roomType->title }}" style="height: 240px; object-fit: cover;">
                                <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-4">${{ number_format($roomType->price, 2) }}/Night</small>
                            </div>
                            <div class="p-4 mt-2">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="mb-0">{{ $roomType->title }}</h5>
                                    <div class="ps-2 text-nowrap" aria-label="{{ $roomType->star }} stars">
                                        @for ($star = 0; $star < min(5, max(0, (int) $roomType->star)); $star++)
                                            <small class="fa fa-star text-primary"></small>
                                        @endfor
                                    </div>
                                </div>
                                @if (!empty($roomType->accessories))
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        @foreach ((array) $roomType->accessories as $accessory)
                                            <small class="border rounded py-1 px-2"><i class="fa fa-check text-primary me-1"></i>{{ is_array($accessory) ? ($accessory['name'] ?? '') : $accessory }}</small>
                                        @endforeach
                                    </div>
                                @endif
                                <p class="text-body mb-3">{{ $roomType->description ?: 'Enjoy a comfortable stay in this room.' }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">{{ $roomType->rooms_count }} room(s) available in this room type</small>
                                    @if (! auth()->check() || auth()->user()->hasRole(\App\Enums\UserRole::User))
                                        <a class="btn btn-sm btn-dark rounded py-2 px-4" href="{{ route('bookings.create', $roomType) }}">Book Now</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fa fa-bed fa-3x text-primary mb-3"></i>
                <h4>No rooms are available yet</h4>
                <p class="text-muted mb-0">Please check back soon or contact us for more information.</p>
            </div>
        @endif
    </div>
</div>
@endsection
