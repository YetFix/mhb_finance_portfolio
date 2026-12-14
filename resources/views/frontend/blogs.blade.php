@extends('frontend.layouts.master')
@section('title', 'Insights & Articles | ' . config('company.full_name'))
@section('meta_description', 'Practical articles on accounting, tax, VAT, compliance and running a healthier business in Bangladesh.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Blogs', 'bg' => 'br-4.webp'])

    <!-- Blogs Section Start -->
    <section class="container style-one pt-120 pb-120">
        @include('frontend.partials.section-head', [
            'eyebrow' => 'Insights',
            'title' => 'Articles &amp; <em>updates</em>',
            'lead' => 'Practical notes on accounting, tax, VAT, compliance and running a healthier business.',
        ])
        <div class="row g-4">
            @forelse ($news as $post)
                <div class="col-lg-4 col-md-6 d-flex">
                    <article class="ui-card ui-card--hover blog-tile position-relative w-100 d-flex flex-column p-0 overflow-hidden">
                        <div class="media-round blog-tile__img rounded-0">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="" loading="lazy">
                            @if ($post->category)
                                <span class="ui-badge blog-tile__cat">{{ config('company.blog_categories')[$post->category] ?? ucfirst($post->category) }}</span>
                            @endif
                        </div>
                        <div class="blog-tile__body d-flex flex-column flex-grow-1">
                            <time class="blog-tile__date" datetime="{{ $post->created_at?->toDateString() }}">{{ $post->created_at?->format('d M Y') }}</time>
                            <h3 lang="{{ $post->lang }}"><a href="{{ route('blogs.show', $post) }}" class="text-title stretched-link">{{ $post->title }}</a></h3>
                            <span class="link-arrow mt-auto pt-2">Read article <i class="ri-arrow-right-line"></i></span>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="ui-card empty-state">
                        <span class="ui-icon"><i class="ri-article-line"></i></span>
                        <h3>No articles yet</h3>
                        <p class="text-para mb-0">New insights will appear here soon.</p>
                    </div>
                </div>
            @endforelse
        </div>
        @include('frontend.partials.pagination', ['paginator' => $news])
    </section>
    <!-- Blogs Section End -->
@endsection
