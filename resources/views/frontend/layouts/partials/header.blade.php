@php
    $phones = config('company.phones');
    $email = config('company.email');
    $whatsapp = config('company.whatsapp')
        ? 'https://wa.me/' . config('company.whatsapp') . '?text=' . rawurlencode(config('company.whatsapp_text'))
        : null;
    $socials = array_filter(config('company.socials', []));
    $socialIcons = ['linkedin' => 'ri-linkedin-fill', 'facebook' => 'ri-facebook-fill', 'youtube' => 'ri-youtube-fill', 'x' => 'ri-twitter-x-line'];

    $servicesActive = request()->routeIs('services', 'services.*');
@endphp

{{-- Utility bar (desktop): sits above the navbar, outside the hero overlap --}}
<div class="sh-topbar d-none d-lg-block">
    <div class="container style-two d-flex align-items-center justify-content-between">
        <ul class="sh-topbar__info list-unstyled d-flex align-items-center mb-0">
            <li><i class="ri-map-pin-line"></i>Motijheel C/A, Dhaka</li>
            <li><i class="ri-time-line"></i>{{ config('company.hours') }}</li>
        </ul>
        <ul class="sh-topbar__info list-unstyled d-flex align-items-center mb-0">
            <li><a href="tel:+88{{ $phones[0] }}"><i class="ri-phone-line"></i>{{ $phones[0] }}</a></li>
            <li><a href="mailto:{{ $email }}"><i class="ri-mail-line"></i>{{ $email }}</a></li>
            @foreach ($socials as $network => $url)
                <li class="sh-topbar__social"><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><i class="{{ $socialIcons[$network] ?? 'ri-global-line' }}"></i></a></li>
            @endforeach
        </ul>
    </div>
</div>

<header class="navbar-area sh-nav position-relative z-2" id="navbar">
    <div class="container style-two">
        <div class="sh-nav__inner d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="sh-brand d-flex align-items-center" aria-label="MHBCon home">
                <span class="sh-brand__mark"><img src="{{ asset('frontend/assets/img/logos/logo-mark.webp') }}" alt="" width="150" height="160"></span>
                <span class="sh-brand__text">
                    <strong>MHBCon</strong>
                    <small>Business Consultancy</small>
                </span>
            </a>

            <div class="menu-area">
                <div class="overlay"></div>
                <nav class="menu" aria-label="Main">
                    <div class="menu-mobile-header">
                        <button type="button" class="menu-mobile-arrow bg-transparent border-0" aria-label="Back"><i class="ri-arrow-left-s-line"></i></button>
                        <div class="menu-mobile-title"></div>
                        <button type="button" class="menu-mobile-close bg-transparent border-0" aria-label="Close menu"><i class="ri-close-line"></i></button>
                    </div>
                    <ul class="menu-section p-0 mb-0 lh-1">
                        <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a></li>

                        <li><a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>About</a></li>
                        <li><a href="{{ route('teams') }}" @class(['active' => request()->routeIs('teams')])>Team</a></li>
                        <li><a href="{{ route('gallery') }}" @class(['active' => request()->routeIs('gallery')])>Gallery</a></li>
                        <li><a href="{{ route('career') }}" @class(['active' => request()->routeIs('career')])>Careers</a></li>

                        <li class="menu-item-has-children sh-has-mega">
                            <a href="{{ route('services') }}" @class(['active' => $servicesActive])>Services <i class="ri-arrow-down-s-line"></i></a>
                            <ul class="menu-subs sh-drop sh-drop--mega list-unstyled">
                                @foreach ($navServices as $navService)
                                    <li><a href="{{ route('services.show', $navService) }}" @class(['active' => request()->route('service')?->is($navService)])>{{ $navService->title }}</a></li>
                                @endforeach
                                <li class="sh-drop__all"><a href="{{ route('services') }}">View all services <i class="ri-arrow-right-line"></i></a></li>
                            </ul>
                        </li>

                        <li><a href="{{ route('blogs') }}" @class(['active' => request()->routeIs('blogs', 'blogs.*')])>Blog</a></li>
                        <li><a href="{{ route('library') }}" @class(['active' => request()->routeIs('library')])>Library</a></li>

                        <li><a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>Contact</a></li>
                    </ul>

                    {{-- Shown only inside the mobile menu --}}
                    <div class="sh-mobile-contact">
                        <a href="{{ route('contact') }}#contact-form" class="sh-cta w-100 justify-content-center">Book a free consultation <i class="ri-arrow-right-line"></i></a>
                        @if ($whatsapp)
                            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="sh-mobile-contact__row"><i class="ri-whatsapp-fill"></i>Chat on WhatsApp</a>
                        @endif
                        @foreach ($phones as $phone)
                            <a href="tel:+88{{ $phone }}" class="sh-mobile-contact__row"><i class="ri-phone-line"></i>{{ $phone }}</a>
                        @endforeach
                        <a href="mailto:{{ $email }}" class="sh-mobile-contact__row"><i class="ri-mail-line"></i>{{ $email }}</a>
                    </div>
                </nav>
            </div>

            <div class="sh-actions d-flex align-items-center">
                <a href="tel:+88{{ $phones[0] }}" class="sh-icon-btn d-lg-none" aria-label="Call {{ $phones[0] }}"><i class="ri-phone-line"></i></a>
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="sh-wa d-lg-none" aria-label="Chat on WhatsApp" title="Chat on WhatsApp"><i class="ri-whatsapp-fill" aria-hidden="true"></i></a>
                @endif
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="sh-cta sh-cta--wa d-none d-lg-inline-flex" title="Chat on WhatsApp">Free consultation <i class="ri-whatsapp-fill" aria-hidden="true"></i></a>
                @else
                    <a href="{{ route('contact') }}#contact-form" class="sh-cta d-none d-lg-inline-flex">Free consultation <i class="ri-arrow-right-line"></i></a>
                @endif
                <button type="button" class="menu-mobile-trigger d-lg-none" aria-label="Open menu">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
</header>
