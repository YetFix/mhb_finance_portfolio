@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => $news->title,
        'bg' => 'br-5.jpg',
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Blogs', 'url' => route('blogs')],
            ['label' => $news->title],
        ],
    ])

    <!-- Blog Section Start -->
    <div class="container style-one pt-120 pb-120">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="case-img img-container position-relative overflow-hidden round-20 mb-30">
                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="round-20 w-100 object-fit-cover">
                </div>
                <span class="case-category d-inline-block round-oval transition mb-15">{{ ucfirst($news->category) }}</span>
                <div class="fs-xxl-18 text-title">{!! $news->description !!}</div>
            </div>
        </div>
    </div>
    <!-- Blog Section End -->
@endsection
