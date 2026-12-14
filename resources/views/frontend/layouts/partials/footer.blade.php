@php
    $phones = config('company.phones');
    $email = config('company.email');
    $socials = array_filter(config('company.socials', []));
    $socialIcons = ['linkedin' => 'ri-linkedin-fill', 'facebook' => 'ri-facebook-fill', 'youtube' => 'ri-youtube-fill', 'x' => 'ri-twitter-x-line'];
@endphp
<footer class="footer-area sf">
    <div class="container style-one">

        {{-- Call to action (not on the Contact page, which already shows the form) --}}
        @unless (request()->routeIs('contact'))
        <div class="sf-cta">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="sf-cta__eyebrow">Free first consultation</span>
                    <h2 class="sf-cta__title">Let’s make your numbers <em>work for you</em>.</h2>
                    <p class="sf-cta__lead mb-0">Talk to a chartered accountant about accounting, tax, VAT, audit or company affairs. No obligation.</p>
                </div>
                <div class="col-lg-4">
                    <div class="sf-cta__actions d-flex flex-wrap justify-content-lg-end">
                        <a href="{{ route('contact') }}#contact-form" class="sh-cta sh-cta--dark">Book a consultation <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
        @endunless

        {{-- Main columns --}}
        <div class="sf-main row g-5">
            <div class="col-lg-4 col-md-12">
                <a href="{{ route('home') }}" class="sh-brand sh-brand--footer d-inline-flex align-items-center" aria-label="MHBCon home">
                    <span class="sh-brand__mark"><img src="{{ asset('frontend/assets/img/logos/logo-mark.webp') }}" alt="" width="150" height="160"></span>
                    <span class="sh-brand__text">
                        <strong>MHBCon</strong>
                        <small>Business Consultancy</small>
                    </span>
                </a>
                <p class="sf-about">{{ config('company.tagline') }}. {{ config('company.slogan') }}</p>

                <form action="{{ route('subscribe') }}" method="post" class="sf-newsletter">
                    @csrf
                    <label for="sf-email" class="sf-label">Get tax &amp; VAT updates by email</label>
                    <div class="sf-newsletter__field d-flex">
                        <input type="email" id="sf-email" name="email" placeholder="you@company.com" required autocomplete="email">
                        <button type="submit" aria-label="Subscribe"><i class="ri-arrow-right-line"></i></button>
                    </div>
                </form>

                @if ($socials)
                    <ul class="sf-social list-unstyled d-flex mb-0">
                        @foreach ($socials as $network => $url)
                            <li><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><i class="{{ $socialIcons[$network] ?? 'ri-global-line' }}"></i></a></li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <h3 class="sf-title">Company</h3>
                <ul class="sf-links list-unstyled mb-0">
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('teams') }}">Our team</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('career') }}">Careers</a></li>
                    <li><a href="{{ route('blogs') }}">Blog</a></li>
                    <li><a href="{{ route('library') }}">Library</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <h3 class="sf-title">Services</h3>
                <ul class="sf-links list-unstyled mb-0">
                    @foreach ($navServices->take(6) as $navService)
                        <li><a href="{{ route('services.show', $navService) }}">{{ $navService->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('services') }}" class="sf-links__more">All {{ $navServices->count() }} services <i class="ri-arrow-right-line"></i></a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4">
                <h3 class="sf-title">Get in touch</h3>
                <ul class="sf-contact list-unstyled mb-0">
                    <li><i class="ri-map-pin-line"></i><span>{{ config('company.address') }}</span></li>
                    <li><i class="ri-phone-line"></i>
                        <span>@foreach ($phones as $phone)<a href="tel:+88{{ $phone }}">{{ $phone }}</a>@if (! $loop->last)<br>@endif @endforeach</span>
                    </li>
                    <li><i class="ri-mail-line"></i><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    <li><i class="ri-time-line"></i><span>{{ config('company.hours') }}</span></li>
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="sf-bottom d-flex flex-column flex-md-row align-items-center justify-content-between">
            <p class="mb-0">© {{ date('Y') }} {{ config('company.full_name') }}. All rights reserved.</p>
            <ul class="list-unstyled d-flex align-items-center mb-0">
                <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li class="sf-credit"> Design and Developed by <a href="https://yetfix.com" target="_blank" rel="noopener"><span style="color:teal;">Yetfix Limited</span></a></li>
            </ul>
        </div>
    </div>
</footer>
