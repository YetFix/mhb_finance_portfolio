@php
    $features = $service->features_list;
    $preview = array_slice($features, 0, 3);
    $more = count($features) - count($preview);
    $url = route('services.show', $service);
@endphp
<article class="svc-card w-100 mb-30">
    <div class="svc-card__head">
        @isset($number)
            <span class="svc-card__num">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
        @endisset
        <h3 class="svc-card__title"><a href="{{ $url }}" class="stretched-link">{{ $service->title }}</a></h3>
        @if ($service->tagline)
            <p class="svc-card__tagline mb-0">{{ $service->tagline }}</p>
        @endif
    </div>
    <div class="svc-card__body">
        @if (count($preview))
            <ul class="svc-card__list list-unstyled mb-0">
                @foreach ($preview as $feature)
                    <li>{{ $feature }}</li>
                @endforeach
            </ul>
        @endif
        <div class="svc-card__foot">
            <span class="svc-card__link">View service <i class="ri-arrow-right-line"></i></span>
            @if ($more > 0)
                <span class="svc-card__more">+{{ $more }} more</span>
            @endif
        </div>
    </div>
</article>
