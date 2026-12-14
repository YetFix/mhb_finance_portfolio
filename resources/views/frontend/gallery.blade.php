@extends('frontend.layouts.master')
@section('title', 'Gallery | ' . config('company.full_name'))
@section('meta_description', 'Photos from MHBCon\'s work, client meetings and events.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Gallery', 'bg' => 'br-3.webp'])

    <!-- Gallery Section Start -->
    <section class="container style-one pt-120 pb-120">
        @include('frontend.partials.section-head', [
            'eyebrow' => 'Gallery',
            'title' => 'Moments from <em>our work</em>',
        ])
        <div class="row g-4 justify-content-center">
            @forelse ($galleries as $item)
                <div class="col-lg-4 col-sm-6">
                    <a href="{{ asset('storage/' . $item->image) }}" data-fslightbox="gallery" class="gl-tile" aria-label="{{ $item->title ?: 'View image' }}">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title ?? '' }}" loading="lazy">
                        <span class="gl-tile__zoom" aria-hidden="true"><i class="ri-zoom-in-line"></i></span>
                        @if ($item->title)
                            <span class="gl-tile__caption">{{ $item->title }}</span>
                        @endif
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="ui-card empty-state">
                        <span class="ui-icon"><i class="ri-image-line"></i></span>
                        <h3>No photos yet</h3>
                    </div>
                </div>
            @endforelse
        </div>
        @include('frontend.partials.pagination', ['paginator' => $galleries])
    </section>
    <!-- Gallery Section End -->
@endsection

@push('scripts')
    <script src="{{ asset('frontend/assets/js/fslightbox.js') }}" defer></script>
@endpush
