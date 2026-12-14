@extends('frontend.layouts.master')
@section('title', 'About Us – ' . config('company.full_name'))
@section('meta_description', 'Who we are: a Chartered Accountant-led business consultancy in Motijheel, Dhaka, helping companies, entrepreneurs and organisations stay compliant and grow.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'About Us', 'bg' => 'br-1.webp'])

    @php
        $company = config('company');
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $img = fn ($path, $fallback) => $path && $disk->exists($path) ? asset('storage/' . $path) : asset('frontend/assets/img/about/' . $fallback);
    @endphp

    <!-- About Section Start -->
    <section class="about-area style-two pt-115 pb-90">
        <div class="container style-one">
            @include('frontend.partials.intro-block', ['text' => $about->heading ?? ($company['about'] . ' ' . $company['about_more'])])
            @include('frontend.partials.about-overview', [
                'cards' => [
                    ['title' => 'Our Mission', 'text' => $about->mission ?? $company['objective']],
                    ['title' => 'Our Vision', 'text' => $about->vision ?? $company['slogan'], 'mint' => true],
                ],
                'listTitle' => $about->feature_title ?? 'Our Commitment',
                'list' => $about ? $about->features_list : $company['commitments'],
                'listImage' => $img($about->feature_image ?? null, 'about-img-2.webp'),
                'sideHeading' => $about->side_heading ?? $company['motto'],
                'sideImage' => $img($about->side_image ?? null, 'about-img-4.webp'),
            ])
        </div>
    </section>
    <!-- About Section End -->

    <!-- Why MHBCon Start -->
    <section class="container style-one pb-90" id="why-mhbcon">
        @include('frontend.partials.section-head', [
            'eyebrow' => 'Why MHBCon',
            'title' => 'One partner for your <em>numbers</em> and compliance',
            'lead' => $company['service_line'] . ', under one professional platform.',
        ])
        @include('frontend.partials.why-grid', ['cols' => 3])
    </section>
    <!-- Why MHBCon End -->

    @include('frontend.partials.philosophy-section', ['sectionId' => 'philosophy'])

    <!-- Who We Serve Start -->
    @include('frontend.partials.audiences-section', ['sectionId' => 'who-we-serve', 'class' => 'aud-area--inline'])
    <!-- Who We Serve End -->

    <!-- Commitment & Leadership Start -->
    <section class="container style-one pt-30 pb-120">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7 d-flex">
                <div class="ui-card ui-card--mint w-100">
                    @include('frontend.partials.section-head', [
                        'eyebrow' => $company['commitment_values'],
                        'title' => 'Our <em>commitment</em>',
                        'align' => 'start',
                        'class' => 'mb-20',
                    ])
                    <p class="text-title mb-20">{{ $company['commitment_text'] }} We are committed to delivering:</p>
                    <ul class="check-list check-list--2 commitment-list">
                        @foreach ($company['commitments'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-5 d-flex">
                <div class="ui-card ui-card--dark w-100 d-flex flex-column">
                    <span class="eyebrow align-self-start">Leadership</span>
                    <div class="d-flex align-items-center gap-3 mb-20">
                        <span class="leader-avatar">{{ collect(explode(' ', \Illuminate\Support\Str::before($company['ceo']['name'], ',')))->reject(fn ($w) => str_ends_with($w, '.'))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
                        <div>
                            <h3 class="mb-1">{{ $company['ceo']['name'] }}</h3>
                            <p class="mb-0 text-gray">{{ $company['ceo']['title'] }} · {{ $company['ceo']['role'] }}</p>
                        </div>
                    </div>
                    <blockquote class="leader-quote">“{{ $company['motto'] }}”</blockquote>
                    <a href="{{ route('contact') }}" class="link-arrow mt-auto">Book a consultation <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!-- Commitment & Leadership End -->
@endsection
