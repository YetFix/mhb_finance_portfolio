<div class="service-card style-two position-relative z-1 round-20 mb-30" data-cue="anim-left" data-duration="500">
    <img src="{{ asset('storage/' . $service->icon) }}" alt="{{ $service->title }}">
    <h3 class="fs-24"><a href="{{ route('services') }}" class="text-title link-hover-primary transition">{{ $service->title }}</a></h3>
    @if (count($service->features_list))
        <ul class="feature-list style-one list-unstyled">
            @foreach ($service->features_list as $feature)
                <li class="position-relative fs-xxl-18"><img src="{{ asset('frontend/assets/img/icons/check.svg') }}" alt="Icon" class="position-absolute start-0">{{ $feature }}</li>
            @endforeach
        </ul>
    @endif
    <a href="{{ route('services') }}" class="btn style-one d-inline-flex align-items-center">
        <span class="btn-icon-one d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
        <span class="btn-text fw-bold d-flex flex-column align-items-center justify-content-center transition">Discover More</span>
        <span class="btn-icon-two d-flex flex-column align-items-center justify-content-center rounded-circle transition"><img src="{{ asset('frontend/assets/img/icons/right-arrow.svg') }}" alt="Icon" class="d-block mx-auto"></span>
    </a>
</div>
