{{--
    Search and social-share tags for every public page.
    Pages set: @section('title'), @section('meta_description') and optionally
    @section('og_image') (absolute URL), @section('og_type'), @section('og_locale').
    Section values arrive already HTML-escaped, so they are printed raw here.
--}}
@php
    $seoTitle = trim($__env->yieldContent('title')) ?: e(config('company.full_name') . ' | ' . config('company.tagline'));
    $seoDescription = trim($__env->yieldContent('meta_description')) ?: e(config('company.about'));
    $seoImage = trim($__env->yieldContent('og_image')) ?: asset('frontend/assets/img/og-default.jpg');
    $page = (int) request()->query('page', 1);
    $canonical = url()->current() . ($page > 1 ? '?page=' . $page : '');
@endphp
<title>{!! $seoTitle !!}</title>
<meta name="description" content="{!! $seoDescription !!}">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:site_name" content="{{ config('company.full_name') }}">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:locale" content="@yield('og_locale', 'en_US')">
<meta property="og:title" content="{!! $seoTitle !!}">
<meta property="og:description" content="{!! $seoDescription !!}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{!! $seoImage !!}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{!! $seoTitle !!}">
<meta name="twitter:description" content="{!! $seoDescription !!}">
<meta name="twitter:image" content="{!! $seoImage !!}">
