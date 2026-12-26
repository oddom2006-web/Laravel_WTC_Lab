@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 600px;">
    <h2 class="mb-1">Book {{ $roomType->title }}</h2>
    <p class="text-muted">${{ number_format($roomType->price, 2) }} / night</p>

    <form method="POST" action="{{ route('bookings.store', $roomType) }}">
        @csrf
        @foreach (['check_in' => 'Check in', 'check_out' => 'Check out'] as $field => $label)
            <div class="mb-3">
                <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                <input type="date" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, request($field)) }}" min="{{ today()->toDateString() }}" class="form-control @error($field) is-invalid @enderror" required>
                @error($field)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endforeach
        <div class="row mb-3">
            @foreach (['adults' => [1, 3], 'children' => [0, 3]] as $field => [$min, $max])
                <div class="col">
                    <label for="{{ $field }}" class="form-label">{{ ucfirst($field) }}</label>
                    <select id="{{ $field }}" name="{{ $field }}" class="form-select">
                        @foreach (range($min, $max) as $number)
                            <option value="{{ $number }}" @selected((int) old($field, request($field, $min)) === $number)>{{ $number }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
        <button type="submit" class="btn btn-primary">Confirm booking</button>
        <a href="{{ route('pages.rooms') }}" class="btn btn-link">Back</a>
    </form>
</div>
@endsection
