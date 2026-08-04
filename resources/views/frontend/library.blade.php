@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Library', 'bg' => 'br-9.jpg'])

    <style>
        .library-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .library-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0, 37, 44, 0.12); }
    </style>

    <!-- Library Section Start -->
    <div class="container style-one pt-120 pb-90">
        @forelse ($libraries as $category => $items)
            <div class="mb-45">
                <h2 class="section-title style-two fw-semibold mb-35">{{ $category }}</h2>
                <div class="row justify-content-center">
                    @foreach ($items as $item)
                        <div class="col-xxl-3 col-lg-4 col-md-6 mb-30">
                            <div class="library-card round-20 p-4 h-100 text-center d-flex flex-column shadow-sm {{ $loop->iteration % 2 === 0 ? 'bg_secondary' : 'bg-albastor' }}">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg_primary mx-auto mb-20" style="width:64px;height:64px;">
                                    <i class="ri-file-pdf-2-line text-white" style="font-size:28px;"></i>
                                </div>
                                <h3 class="fs-24 mb-20 flex-grow-1">
                                    <a href="{{ asset('storage/' . $item->file) }}" target="_blank" class="text-title link-hover-primary transition">{{ $item->title }}</a>
                                </h3>
                                <a href="{{ asset('storage/' . $item->file) }}" target="_blank" class="btn style-one d-inline-flex align-items-center mx-auto">
                                    <span class="btn-icon-one d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
                                    <span class="btn-text fw-bold d-flex flex-column align-items-center justify-content-center transition">View / Download</span>
                                    <span class="btn-icon-two d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="fs-xxl-18 text-title text-center mb-0">No resources have been added yet.</p>
        @endforelse
    </div>
    <!-- Library Section End -->
@endsection
