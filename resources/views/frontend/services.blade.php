@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Services', 'bg' => 'br-2.jpg'])

    <!-- Services Section Start -->
    <div class="container style-one pt-120 pb-90">
        <div class="row justify-content-center">
            @forelse ($services as $service)
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    @include('frontend.partials.service-card', ['service' => $service])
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
