@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Blogs', 'bg' => 'br-4.jpg'])

    <!-- Blogs Section Start -->
    <div class="container style-one pt-120 pb-120">
        <div class="row justify-content-center">
            @forelse ($news as $post)
                <div class="col-xxl-4 col-lg-4 col-md-6 mb-30">
                    <div class="case-card style-two">
                        <div class="case-img img-container position-relative hover-text-target overflow-hidden round-20" data-cursor-text="Read More">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="round-20 w-100 object-fit-cover">
                            <span class="case-category d-inline-block position-absolute round-oval transition">{{ ucfirst($post->category) }}</span>
                            <a href="{{ route('blogs.show', $post) }}" class="position-absolute top-0 start-0 w-100 h-100"></a>
                        </div>
                        <h3 class="fs-24 mb-0 mt-20"><a href="{{ route('blogs.show', $post) }}" class="text-title link-hover-primary transition">{{ $post->title }}</a></h3>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="fs-xxl-18 text-title mb-0">No blog posts have been added yet.</p>
                </div>
            @endforelse
        </div>
    </div>
    <!-- Blogs Section End -->
@endsection
