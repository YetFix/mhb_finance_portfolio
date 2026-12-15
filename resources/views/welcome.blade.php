@extends('frontend.layouts.master')
@push('head')
    <link rel="preload" as="image" href="{{ asset('frontend/assets/img/hero/hero-bg-5.webp') }}" fetchpriority="high">
    @php
        $hours = config('company.opening_hours');
        $address = config('company.address_parts');
        $business = [
            '@type' => ['ProfessionalService', 'AccountingService'],
            '@id' => route('home') . '#business',
            'name' => config('company.full_name'),
            'alternateName' => config('company.name'),
            'description' => config('company.about'),
            'slogan' => config('company.tagline'),
            'url' => route('home'),
            'logo' => asset('frontend/assets/img/logos/logo-mark.webp'),
            'image' => asset('frontend/assets/img/og-default.jpg'),
            'email' => config('company.email'),
            'telephone' => array_map(fn ($p) => '+88' . $p, config('company.phones')),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address['street'],
                'addressLocality' => $address['locality'],
                'postalCode' => $address['postal_code'],
                'addressCountry' => $address['country'],
            ],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $hours['days'],
                'opens' => $hours['opens'],
                'closes' => $hours['closes'],
            ]],
            'areaServed' => ['@type' => 'Country', 'name' => 'Bangladesh'],
            'founder' => array_filter(['@type' => 'Person', 'name' => config('company.ceo.name'), 'jobTitle' => config('company.ceo.title'), 'email' => config('company.ceo.email')]),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Services',
                'itemListElement' => $services->map(fn ($s) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $s->title, 'url' => route('services.show', $s)],
                ])->values()->all(),
            ],
        ];
        if ($sameAs = array_values(array_filter(config('company.socials', [])))) {
            $business['sameAs'] = $sameAs;
        }
    @endphp
    @include('frontend.partials.json-ld', ['data' => $business])
@endpush

@section('content')
    @php
        $company = config('company');
        $arrow = asset('frontend/assets/img/icons/right-arrow.svg');
        $check = asset('frontend/assets/img/icons/check.svg');
    @endphp

                    <!-- Hero Section Start -->
                    <section class="hx" aria-label="Introduction">
                        <div class="container style-one">
                            <div class="row g-4 g-lg-5 align-items-center">
                                <div class="col-lg-7">
                                    <h1 class="hx__title">Professional solutions for <em>sustainable business growth</em></h1>
                                    <p class="hx__lead">{{ $company['about'] }}</p>
                                    <div class="hx__actions">
                                        <a href="{{ route('contact') }}#contact-form" class="sh-cta">Book a free consultation <i class="ri-arrow-right-line"></i></a>
                                        <a href="{{ route('services') }}" class="hx__ghost">Explore services <i class="ri-arrow-right-up-line"></i></a>
                                    </div>
                                    <dl class="hx__facts">
                                        <div><dt>{{ $services->count() ?: 10 }}</dt><dd>Core services</dd></div>
                                        <div><dt>CA-led</dt><dd>Chartered Accountant</dd></div>
                                        <div><dt>Motijheel</dt><dd>Head office, Dhaka</dd></div>
                                    </dl>
                                </div>
                                <div class="col-lg-5">
                                    <figure class="hx__media">
                                        <img src="{{ asset('frontend/assets/img/hero/hero-bg-5.webp') }}" alt="MHBCon consultants in a client meeting" fetchpriority="high">
                                        <figcaption class="hx__call">
                                            <span class="hx__call-icon"><i class="ri-phone-line"></i></span>
                                            <span>
                                                <small>Talk to a consultant</small>
                                                <a href="tel:+88{{ $company['phones'][0] }}">{{ $company['phones'][0] }}</a>
                                                <small class="hx__call-hours">{{ $company['hours'] }}</small>
                                            </span>
                                        </figcaption>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="hx__strip">
                            <div class="container style-one">
                                <ul>
                                    @foreach (['Accounting', 'Audit & Assurance', 'Tax', 'VAT', 'Company Affairs', 'Internal Control', 'Business Advisory'] as $area)
                                        <li>{{ $area }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </section>
                    <!-- Hero Section End -->

                    <!-- About Section Start -->
                    <section class="about-area style-two pt-115 pb-90" id="about">
                        <div class="container style-one">
                            @include('frontend.partials.intro-block', ['text' => $company['about'] . ' ' . $company['about_more'], 'link' => true])
                            @include('frontend.partials.about-overview', [
                                'cards' => [
                                    ['title' => 'Our Objective', 'text' => $company['objective']],
                                    ['title' => 'Our Promise', 'text' => $company['slogan'], 'mint' => true],
                                ],
                                'listTitle' => 'Our Commitment',
                                'list' => $company['commitments'],
                                'listImage' => asset('frontend/assets/img/about/about-img-2.webp'),
                                'sideHeading' => $company['motto'],
                                'sideImage' => asset('frontend/assets/img/about/about-img-4.webp'),
                            ])
                        </div>
                    </section>
                    <!-- About Section End -->

                    <!-- Service Section Start -->
                    <section class="svc-band" id="services">
                        <div class="container style-one">
                        @include('frontend.partials.section-head', [
                            'eyebrow' => 'What we do',
                            'title' => 'Our core <em>services</em>',
                            'lead' => $company['service_line'],
                        ])
                        <div class="row">
                            @foreach ($services->take(6) as $service)
                                <div class="col-xl-4 col-md-6 d-flex">
                                    @include('frontend.partials.service-card', ['service' => $service, 'number' => $loop->iteration])
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center pt-2">
                            <a href="{{ route('services') }}" class="btn style-one d-inline-flex align-items-center">
                                <span class="btn-icon-one d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ $arrow }}" alt=""></span>
                                <span class="btn-text fw-bold d-flex flex-column align-items-center justify-content-center transition">View all {{ $services->count() }} services</span>
                                <span class="btn-icon-two d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ $arrow }}" alt=""></span>
                            </a>
                        </div>
                        </div>
                    </section>
                    <!-- Service Section End -->

                    <!-- Who We Serve Start -->
                    @include('frontend.partials.audiences-section')
                    <!-- Who We Serve End -->

                    @include('frontend.partials.philosophy-section', ['sectionId' => 'how-we-work'])

                    <!-- Why Choose Us Section Start -->
                    <section class="why-band" id="why-mhbcon">
                        <div class="container style-one position-relative">
                            <div class="row g-4 g-lg-5 align-items-start">
                                <div class="col-lg-5">
                                    <div class="why-band__intro">
                                        @include('frontend.partials.section-head', [
                                            'eyebrow' => 'Why MHBCon',
                                            'title' => 'Integrated, practical and <em>confidential</em> consultancy',
                                            'lead' => $company['why'][5]['text'],
                                            'align' => 'start',
                                            'dark' => true,
                                        ])
                                        <figure class="why-band__media mb-0">
                                            <img src="{{ asset('frontend/assets/img/about/wh-img-5.webp') }}" alt="" loading="lazy">
                                            <figcaption class="why-band__quote">
                                                <i class="ri-double-quotes-l" aria-hidden="true"></i>
                                                {{ $company['objective'] }}
                                                <span>Our objective</span>
                                            </figcaption>
                                        </figure>
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    @include('frontend.partials.why-grid', ['cols' => 2, 'dark' => true])
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Why Choose Us Section End -->

                    @include('frontend.partials.contact-section', ['sectionId' => 'contact'])

                    @includeWhen($banner, 'frontend.partials.popup-banner')
@endsection
