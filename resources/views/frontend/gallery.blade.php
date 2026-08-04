@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Gallery', 'bg' => 'br-3.jpg'])

    <!-- Gallery Section Start -->
    <div class="container style-one pt-120 pb-120">
        <div class="row justify-content-center">
            @forelse ($galleries as $item)
                <div class="col-xxl-3 col-lg-4 col-md-6 mb-30">
                    <a href="{{ asset('storage/' . $item->image) }}" data-fslightbox="gallery" class="case-img img-container position-relative hover-text-target overflow-hidden round-20 d-block" data-cursor-text="View">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title ?? 'Gallery Image' }}" class="round-20 w-100 h-100 object-fit-cover">
                        @if ($item->title)
                            <span class="case-category d-inline-block position-absolute round-oval transition">{{ $item->title }}</span>
                        @endif
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="fs-xxl-18 text-title mb-0">No gallery images have been added yet.</p>
                </div>
            @endforelse
        </div>
    </div>
    <!-- Gallery Section End -->
@endsection
