@extends('frontend.layouts.master')
@section('title', $news->title . ' | ' . config('company.full_name'))
@php($summary = \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish(html_entity_decode(strip_tags((string) $news->description))), 155))
@section('meta_description', $summary)
@section('og_type', 'article')
@section('og_image', asset('storage/' . $news->image))
@section('og_locale', $news->lang === 'bn' ? 'bn_BD' : 'en_US')
@push('head')
    <meta property="article:published_time" content="{{ $news->created_at?->toAtomString() }}">
    <meta property="article:modified_time" content="{{ $news->updated_at?->toAtomString() }}">
    @include('frontend.partials.json-ld', ['data' => [
        '@type' => 'Article',
        'headline' => \Illuminate\Support\Str::limit($news->title, 110),
        'description' => $summary,
        'image' => [asset('storage/' . $news->image)],
        'inLanguage' => $news->lang,
        'datePublished' => $news->created_at?->toAtomString(),
        'dateModified' => $news->updated_at?->toAtomString(),
        'mainEntityOfPage' => route('blogs.show', $news),
        'author' => ['@type' => 'Organization', 'name' => config('company.full_name'), 'url' => route('home')],
        'publisher' => [
            '@type' => 'Organization',
            'name' => config('company.full_name'),
            'logo' => ['@type' => 'ImageObject', 'url' => asset('frontend/assets/img/logos/logo-mark.webp')],
        ],
    ]])
@endpush
@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => 'Blog',
        'bg' => 'br-5.webp',
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Blogs', 'url' => route('blogs')],
            ['label' => \Illuminate\Support\Str::limit($news->title, 40)],
        ],
    ])

    <!-- Blog Section Start -->
    <article class="container style-one pt-120 pb-120" lang="{{ $news->lang }}">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <header class="article-head mb-30">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-15" lang="en">
                        @if ($news->category)
                            <span class="ui-badge ui-badge--open">{{ config('company.blog_categories')[$news->category] ?? ucfirst($news->category) }}</span>
                        @endif
                        <time class="blog-tile__date mb-0" datetime="{{ $news->created_at?->toDateString() }}">{{ $news->created_at?->format('d M Y') }}</time>
                    </div>
                    <h1 class="sec-title">{{ $news->title }}</h1>
                </header>
                <div class="media-round article-cover mb-40">
                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
                </div>
                <div class="article-body rich-text">{!! \Illuminate\Support\Str::sanitizeHtml($news->description) !!}</div>
                <div class="ui-card ui-card--dark d-flex flex-wrap align-items-center justify-content-between gap-3 mt-40" lang="en">
                    <div>
                        <h3 class="mb-1">Need advice on this topic?</h3>
                        <p class="mb-0">Talk to {{ config('company.name') }}: {{ config('company.phones')[0] }}</p>
                    </div>
                    <a href="{{ route('contact') }}#contact-form" class="link-arrow">Book a free consultation <i class="ri-arrow-right-line"></i></a>
                </div>
                <a href="{{ route('blogs') }}" class="link-arrow mt-30" lang="en"><i class="ri-arrow-left-line"></i> All articles</a>
            </div>
        </div>
    </article>
    <!-- Blog Section End -->
@endsection
