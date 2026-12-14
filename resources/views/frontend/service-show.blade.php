@extends('frontend.layouts.master')
@section('title', $service->title . ' – ' . config('company.full_name'))
@section('meta_description', $service->tagline ?: config('company.tagline'))
@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => $service->title,
        'bg' => 'br-2.webp',
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Services', 'url' => route('services')],
            ['label' => $service->title],
        ],
    ])

    <!-- Service Detail Start -->
    <section class="container style-one pt-120 pb-90">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="ui-card service-detail">
                    <span class="eyebrow mb-20">Service {{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="sec-title mb-15">{{ $service->title }}</h2>
                    @if ($service->tagline)
                        <p class="sec-lead mt-0 mb-35">{{ $service->tagline }}</p>
                    @endif

                    <h3 class="service-detail__sub">What's included</h3>
                    <ul class="check-list check-list--2 service-detail__list mb-35">
                        @foreach ($service->features_list as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>

                    @if ($service->focus)
                        <div class="ui-card ui-card--mint d-flex align-items-center gap-3 py-3">
                            <i class="ri-focus-3-line fs-4 text-title"></i>
                            <p class="fw-semibold text-title mb-0">{{ $service->focus }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="service-sidebar">
                    <div class="ui-card mb-4">
                        <h3 class="mb-15">All services</h3>
                        <ul class="service-nav list-unstyled mb-0">
                            @foreach ($services as $item)
                                <li>
                                    <a href="{{ route('services.show', $item) }}" @class(['d-flex justify-content-between align-items-center', 'active' => $item->id === $service->id])>
                                        <span>{{ $item->title }}</span>
                                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="ui-card ui-card--dark">
                        <span class="eyebrow">Free consultation</span>
                        <h3 class="service-cta__title">Need help with {{ \Illuminate\Support\Str::lower($service->title) }}?</h3>
                        <ul class="list-unstyled mb-20">
                            @foreach (config('company.phones') as $phone)
                                <li class="mb-1"><a href="tel:+88{{ $phone }}" class="text_secondary fw-bold fs-xxl-18">{{ $phone }}</a></li>
                            @endforeach
                            <li><a href="mailto:{{ config('company.email') }}" class="text-white">{{ config('company.email') }}</a></li>
                        </ul>
                        <a href="{{ route('contact', ['service' => $service->title]) }}#contact-form" class="link-arrow">Get a free consultation <i class="ri-arrow-right-line"></i></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
    <!-- Service Detail End -->
@endsection
