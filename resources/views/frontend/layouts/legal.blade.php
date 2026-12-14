{{-- Shared layout for legal pages. Child views set $toc (id => heading) and the 'legal' section. --}}
@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => $pageTitle, 'bg' => 'br-7.webp'])

    <div class="container style-one pt-120 pb-120">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-xl-3 mb-30 d-none d-lg-block">
                <nav class="legal-toc bg-white round-20" aria-label="On this page">
                    <h2 class="fs-18 fw-semibold mb-15">On this page</h2>
                    <ol class="list-unstyled mb-0">
                        @foreach ($toc as $id => $heading)
                            <li><a href="#{{ $id }}" class="link-hover-primary">{{ $heading }}</a></li>
                        @endforeach
                    </ol>
                </nav>
            </div>
            <div class="col-lg-8 col-xl-8">
                <article class="legal-doc rich-text">
                    <p class="legal-updated">Last updated: {{ config('company.legal_updated') }}</p>
                    @yield('legal')

                    <div class="legal-contact bg_secondary round-20 mt-40">
                        <h3 class="fs-24 mb-12">Questions?</h3>
                        <p class="mb-8">{{ config('company.full_name') }}<br>{{ config('company.address') }}</p>
                        <p class="mb-0">
                            <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
                            @foreach (config('company.phones') as $phone)
                                &nbsp;·&nbsp;<a href="tel:+88{{ $phone }}">{{ $phone }}</a>
                            @endforeach
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </div>
@endsection
