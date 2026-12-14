@extends('frontend.layouts.master')
@section('title', 'Our Core Services – ' . config('company.full_name'))
@section('meta_description', 'Accounting, audit, tax, VAT, RJSC and company secretarial, CFO and business advisory services for businesses in Bangladesh.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Services', 'bg' => 'br-2.webp'])

    <!-- Services Section Start -->
    <div class="container style-one pt-120 pb-90">
        @include('frontend.partials.section-head', [
            'eyebrow' => 'What we do',
            'title' => 'Our core <em>services</em>',
            'lead' => config('company.service_line'),
        ])
        <div class="row justify-content-center">
            @forelse ($services as $service)
                <div class="col-xl-4 col-md-6 d-flex">
                    @include('frontend.partials.service-card', ['service' => $service, 'number' => $loop->iteration])
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="fs-xxl-18 text-title mb-0">No services have been added yet.</p>
                </div>
            @endforelse
        </div>
    </div>
    <!-- Services Section End -->
@endsection
