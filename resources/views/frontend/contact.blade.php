@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Contact Us', 'bg' => 'br-7.jpg'])

    @if ($offices->count())
        <!-- Offices Section Start -->
        <div class="container style-one pt-120 pb-90">
            <div class="row justify-content-center">
                @foreach ($offices as $office)
                    <div class="col-xxl-3 col-lg-4 col-md-6 mb-30">
                        <div class="case-img img-container position-relative overflow-hidden round-20 mb-20">
                            <img src="{{ asset('storage/' . $office->image) }}" alt="{{ $office->name }}" class="round-20 w-100 h-100 object-fit-cover">
                        </div>
                        <h3 class="fs-24 mb-12">{{ $office->name }}</h3>
                        <p class="fs-xxl-18 text-title mb-8">{{ $office->address }}</p>
                        <p class="fs-xxl-18 text-title mb-8"><a href="tel:{{ $office->phone }}" class="link-hover-primary">{{ $office->phone }}</a></p>
                        <p class="fs-xxl-18 text-title mb-0"><a href="mailto:{{ $office->email }}" class="link-hover-primary">{{ $office->email }}</a></p>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- Offices Section End -->
    @endif

    <!-- Contact Section Start -->
    <div class="contact-area style-one pt-90 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-md-5 mb-sm-30">
                    <div class="d-flex flex-column justify-content-between h-100">
                        <h2 class="section-title style-two fw-semibold reveal-text-bottom mb-45">
                            <span class="position-relative z-1">Get In Touch</span> For A Free Consultation
                        </h2>
                        @if ($contact)
                            <div class="contact-address style-one d-flex flex-wrap align-items-center me-xxl-5 w-xxl-50 w-xl-75 mb-25">
                                <span class="contact-icon d-flex flex-column align-items-center justify-content-center rounded-circle"><i class="ri-map-pin-line"></i></span>
                                <p class="fs-xxl-18 text-title mb-0">{{ $contact->address }}</p>
                            </div>
                            <ul class="contact-info list-unstyled d-flex flex-column mb-0">
                                <li class="fs-24 mb-8"><a href="tel:{{ $contact->phone }}" class="contact-num fw-bold text_secondary link-hover-secondary d-inline-block">{{ $contact->phone }}</a></li>
                                <li class="fs-xxl-18 d-inline-block"><a href="mailto:{{ $contact->email }}" class="contact-mail fw-semibold text-title hover-text-secondary d-inline-block">{{ $contact->email }}</a></li>
                            </ul>
                        @endif
                    </div>
                </div>
                <div class="col-xl-6 col-md-7 ps-xxl-4">
                    <form action="{{ route('send') }}" class="contact-form style-one" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-45">
                                    <input type="text" name="name" class="w-100 bg-transparent fs-xxl-18 text-title outline-0" placeholder="Name*" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-45">
                                    <input type="text" name="phone" class="w-100 bg-transparent fs-xxl-18 text-title outline-0" placeholder="phone*" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-45">
                                    <input type="text" name="service" class="w-100 bg-transparent fs-xxl-18 text-title outline-0" placeholder="Service Name*" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-45">
                                    <input type="text" name="address" class="w-100 bg-transparent fs-xxl-18 text-title outline-0" placeholder="Your Address*" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-22">
                                    <textarea name="message" class="w-100 bg-transparent fs-xxl-18 text-title outline-0 resize-0" placeholder="Your Message"></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn style-two d-flex align-items-center">
                                    <span class="btn-icon-one d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
                                    <span class="btn-text fw-bold d-flex flex-column align-items-center justify-content-center transition">Send Message</span>
                                    <span class="btn-icon-two d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact Section End -->
@endsection
