@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'About Us', 'bg' => 'br-1.jpg'])

    <!-- About Section Start -->
    <div class="about-area style-two pt-115 pb-90">
        <div class="container style-one">
            <h2 class="section-title style-two fw-semibold text-center reveal-text-bottom mb-45">{{ $about->heading }}</h2>
            <div class="row align-items-stretch">
                <div class="col-xl-6 mb-30">
                    <div class="about-content bg-white round-20">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="about-card style-one round-10 bg-albastor mb-25">
                                    <h3 class="fs-24 mb-12">Our Mission</h3>
                                    <p class="fs-xxl-18 mb-0">{{ $about->mission }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="about-card style-one round-10 bg_secondary mb-25">
                                    <h3 class="fs-24 mb-12">Our Vision</h3>
                                    <p class="fs-xxl-18 text-title mb-0">{{ $about->vision }}</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="features-wrap d-flex flex-wrap align-items-center mb-25">
                                    <div class="feature-img round-15">
                                        <img src="{{ asset('storage/' . $about->feature_image) }}" alt="Image" class="round-15">
                                    </div>
                                    <div class="feature-info">
                                        <h3 class="fs-24">{{ $about->feature_title }}</h3>
                                        <ul class="feature-list style-one list-unstyled">
                                            @foreach ($about->features_list as $feature)
                                                <li class="fs-xxl-18 position-relative"><img src="{{ asset('frontend/assets/img/icons/check.svg') }}" alt="Icon" class="position-absolute start-0">{{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 mb-30">
                    <div class="about-img-wrap position-relative z-1 h-100 overflow-hidden bg_primary">
                        <h3 class="text-white fs-24 fw-bold mb-32">{{ $about->side_heading }}</h3>
                        <img src="{{ asset('storage/' . $about->side_image) }}" alt="Image" class="about-img move-left-two">
                        <img src="{{ asset('frontend/assets/img/about/logo-text.png') }}" alt="Image" class="logo-text position-absolute bottom-0 end-0 z-n1">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About Section End -->
@endsection
