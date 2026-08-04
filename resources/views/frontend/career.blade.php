@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Career', 'bg' => 'br-8.jpg'])

    <!-- Career Section Start -->
    <div class="container style-one pt-120 pb-120">
        <div class="row justify-content-center">
            <div class="col-xl-9">
                @forelse ($careers as $career)
                    <div class="case-card style-two bg-white round-20 p-4 mb-25 d-flex flex-wrap align-items-center justify-content-between">
                        <div>
                            <h3 class="fs-24 mb-8">{{ $career->title }}</h3>
                            @if ($career->deadline)
                                <p class="fs-xxl-18 text-title mb-0">Application Deadline: {{ $career->deadline->format('d M, Y') }}</p>
                            @endif
                        </div>
                        <a href="{{ asset('storage/' . $career->circular) }}" target="_blank" class="btn style-one d-inline-flex align-items-center">
                            <span class="btn-icon-one d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
                            <span class="btn-text fw-bold d-flex flex-column align-items-center justify-content-center transition">Download Circular</span>
                            <span class="btn-icon-two d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
                        </a>
                    </div>
                @empty
                    <p class="fs-xxl-18 text-title text-center mb-0">No open positions at the moment. Please check back later.</p>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Career Section End -->
@endsection
