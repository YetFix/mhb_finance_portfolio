@extends('frontend.layouts.master')
@section('title', 'Contact Us | ' . config('company.full_name'))
@section('meta_description', 'Call ' . config('company.phones')[0] . ', email ' . config('company.email') . ' or visit our Motijheel, Dhaka office. Book a free consultation with MHBCon.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Contact Us', 'bg' => 'br-7.webp'])

    @if ($offices->count())
        <!-- Offices Section Start -->
        <div class="container style-one pt-120 pb-90">
            <div class="row justify-content-center">
                @foreach ($offices as $office)
                    <div class="col-xxl-3 col-lg-4 col-md-6 mb-30">
                        <div class="case-img img-container card-media position-relative overflow-hidden round-20 mb-20">
                            <img src="{{ asset('storage/' . $office->image) }}" alt="{{ $office->name }}" class="round-20 w-100 h-100 object-fit-cover" loading="lazy">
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

    @include('frontend.partials.contact-section', ['preselect' => request('service')])
@endsection
