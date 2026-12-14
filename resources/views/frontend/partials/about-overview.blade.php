{{--
    About overview grid used on home and about.
    Params: $cards = [['title' => , 'text' => , 'mint' => bool], x2], $listTitle, $list (array),
            $listImage (url|null), $sideHeading, $sideImage (url|null).
--}}
<div class="row g-4 align-items-stretch">
    <div class="col-lg-7">
        <div class="row g-4">
            @foreach ($cards as $card)
                <div class="col-md-6 d-flex">
                    <div @class(['ui-card w-100', 'ui-card--mint' => $card['mint'] ?? false])>
                        <span class="eyebrow eyebrow--plain">{{ $card['title'] }}</span>
                        <p class="about-card-text mb-0">{{ $card['text'] }}</p>
                    </div>
                </div>
            @endforeach
            <div class="col-12">
                <div class="ui-card d-flex flex-column flex-md-row gap-4 align-items-md-center">
                    @if ($listImage)
                        <div class="media-round about-list-img flex-shrink-0">
                            <img src="{{ $listImage }}" alt="" loading="lazy">
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <h3 class="mb-15">{{ $listTitle }}</h3>
                        <ul class="check-list check-list--2">
                            @foreach ($list as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5 d-flex">
        <div class="ui-card ui-card--dark about-side w-100 d-flex flex-column overflow-hidden">
            <span class="eyebrow">{{ $sideEyebrow ?? 'Our motto' }}</span>
            <h3 class="about-side__title">{{ $sideHeading }}</h3>
            <a href="{{ route('contact') }}" class="link-arrow mt-2">Book a free consultation <i class="ri-arrow-right-line"></i></a>
            @if ($sideImage)
                <img src="{{ $sideImage }}" alt="" class="about-side__img mt-auto" loading="lazy">
            @endif
        </div>
    </div>
</div>
