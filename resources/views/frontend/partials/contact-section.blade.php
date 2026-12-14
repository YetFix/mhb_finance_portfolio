{{--
    Static "Get in touch" block shared by the home and contact pages: no scroll animations.
    Params: $services (collection with ->title), optional $sectionId, $contact (Contact row), $preselect.
--}}
@php
    $address = $contact->address ?? config('company.address');
    $email = $contact->email ?? config('company.email');
    $phones = collect([$contact->phone ?? null])->merge(config('company.phones'))->filter()->unique()->values();
    $selected = old('service', $preselect ?? null);
@endphp
<section class="contact-area style-one contact-static pt-120 pb-120" @isset($sectionId) id="{{ $sectionId }}" @endisset>
    <div class="container">
        <div class="contact-panel round-20 overflow-hidden">
            <div class="row g-0">
                {{-- Info --}}
                <div class="col-lg-5">
                    <div class="contact-panel__info bg_primary h-100">
                        <span class="contact-panel__eyebrow">Get In Touch</span>
                        <h2 class="contact-panel__title">Book a free consultation</h2>
                        <p class="contact-panel__lead">Tell us what you need help with: accounts, tax, VAT, audit or company affairs, and we'll get back to you.</p>

                        <ul class="contact-panel__list list-unstyled mb-0">
                            <li>
                                <span class="contact-panel__icon"><i class="ri-map-pin-line"></i></span>
                                <div>
                                    <small>Office</small>
                                    <span>{{ $address }}</span>
                                </div>
                            </li>
                            <li>
                                <span class="contact-panel__icon"><i class="ri-phone-line"></i></span>
                                <div>
                                    <small>Phone</small>
                                    @foreach ($phones as $phone)
                                        <a href="tel:+88{{ preg_replace('/[^0-9]/', '', $phone) }}">{{ $phone }}</a>
                                    @endforeach
                                </div>
                            </li>
                            <li>
                                <span class="contact-panel__icon"><i class="ri-mail-line"></i></span>
                                <div>
                                    <small>Email</small>
                                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                                    @php($ceoEmail = config('company.ceo.email'))
                                    @if ($ceoEmail && $ceoEmail !== $email)
                                        <small class="contact-panel__sub">CEO, direct</small>
                                        <a href="mailto:{{ $ceoEmail }}">{{ $ceoEmail }}</a>
                                    @endif
                                </div>
                            </li>
                            <li>
                                <span class="contact-panel__icon"><i class="ri-time-line"></i></span>
                                <div>
                                    <small>Office hours</small>
                                    <span>{{ config('company.hours') }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Form --}}
                <div class="col-lg-7">
                    <form action="{{ route('send') }}" method="post" id="contact-form" class="contact-panel__form bg-white h-100">
                        @csrf
                        <h3 class="contact-panel__form-title">Send us a message</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="cf-name">Full name</label>
                                <input id="cf-name" type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required maxlength="255" autocomplete="name" @class(['is-invalid' => $errors->has('name')])>
                            </div>
                            <div class="col-md-6">
                                <label for="cf-phone">Phone</label>
                                <input id="cf-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required maxlength="50" autocomplete="tel" @class(['is-invalid' => $errors->has('phone')])>
                            </div>
                            <div class="col-md-6">
                                <label for="cf-service">Service needed</label>
                                <select id="cf-service" name="service" required @class(['is-invalid' => $errors->has('service')])>
                                    <option value="" disabled @selected(! $selected)>Choose a service</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->title }}" @selected($selected === $service->title)>{{ $service->title }}</option>
                                    @endforeach
                                    <option value="Other" @selected($selected === 'Other')>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="cf-address">Address / Company</label>
                                <input id="cf-address" type="text" name="address" value="{{ old('address') }}" placeholder="City or company name" required maxlength="255" autocomplete="street-address" @class(['is-invalid' => $errors->has('address')])>
                            </div>
                            <div class="col-12">
                                <label for="cf-message">Message</label>
                                <textarea id="cf-message" name="message" rows="5" placeholder="How can we help?" required maxlength="5000" @class(['is-invalid' => $errors->has('message')])>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12 d-flex flex-wrap align-items-center gap-3 pt-2">
                                <button type="submit" class="btn style-two d-flex align-items-center">
                                    <span class="btn-icon-one d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="" class="d-block mx-auto"></span>
                                    <span class="btn-text fw-bold d-flex flex-column align-items-center justify-content-center transition">Send Message</span>
                                    <span class="btn-icon-two d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="" class="d-block mx-auto"></span>
                                </button>
                                <small class="contact-panel__note">By sending, you agree to our <a href="{{ route('privacy') }}">Privacy Policy</a>.</small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
