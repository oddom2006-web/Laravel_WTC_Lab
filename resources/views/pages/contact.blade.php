@extends('layouts.app')

@section('header')
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('theme/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Contact Us</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center text-uppercase">
                <li class="breadcrumb-item"><a href="{{ route('pages.home') }}">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Contact</li>
            </ol></nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Contact Us</h6>
            <h1 class="mb-5"><span class="text-primary text-uppercase">Contact</span> For Any Query</h1>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="row gy-4">
                    <div class="col-md-4">
                        <h6 class="section-title text-start text-primary text-uppercase">Booking</h6>
                        <p><i class="fa fa-envelope-open text-primary me-2"></i>{{ config('mail.from.address', 'book@example.com') }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="section-title text-start text-primary text-uppercase">General</h6>
                        <p><i class="fa fa-envelope-open text-primary me-2"></i>{{ config('mail.from.address', 'info@example.com') }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="section-title text-start text-primary text-uppercase">Phone</h6>
                        <p><i class="fa fa-phone-alt text-primary me-2"></i>Contact us by submitting the form</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 wow fadeIn" data-wow-delay="0.1s">
                <iframe class="position-relative rounded w-100 h-100" src="https://www.google.com/maps?q=Phnom%20Penh%2C%20Cambodia&output=embed" style="min-height: 350px; border: 0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map showing Phnom Penh, Cambodia"></iframe>
            </div>
            <div class="col-md-6">
                <div class="wow fadeInUp" data-wow-delay="0.2s">
                    @if (session('contact_success'))
                        <div class="alert alert-success" role="alert">{{ session('contact_success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">Please check the form fields and try again.</div>
                    @endif
                    <form method="POST" action="{{ route('pages.contact.send') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><div class="form-floating">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Your Name" value="{{ old('name') }}" required maxlength="100">
                                <label for="name">Your Name</label>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div></div>
                            <div class="col-md-6"><div class="form-floating">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Your Email" value="{{ old('email') }}" required maxlength="150">
                                <label for="email">Your Email</label>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div></div>
                            <div class="col-12"><div class="form-floating">
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" placeholder="Subject" value="{{ old('subject') }}" required maxlength="150">
                                <label for="subject">Subject</label>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div></div>
                            <div class="col-12"><div class="form-floating">
                                <textarea class="form-control @error('message') is-invalid @enderror" placeholder="Leave a message here" id="message" name="message" style="height: 150px" required maxlength="5000">{{ old('message') }}</textarea>
                                <label for="message">Message</label>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div></div>
                            <div class="col-12"><button class="btn btn-primary w-100 py-3" type="submit">Send Message</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
