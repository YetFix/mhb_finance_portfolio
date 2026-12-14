@php
    $crumbs = $crumbs ?? [['label' => 'Home', 'url' => route('home')], ['label' => $title]];
@endphp
@push('head')
    @include('frontend.partials.json-ld', ['data' => [
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($crumbs)->values()->map(fn ($crumb, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => html_entity_decode(strip_tags($crumb['label'])),
            'item' => $crumb['url'] ?? url()->current(),
        ])->all(),
    ]])
@endpush
<div class="hero-area style-two page-banner position-relative z-1 overflow-hidden bg_primary">
    <img src="{{ asset('frontend/assets/img/breadcrumb/' . $bg) }}" alt="{{ $title }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(48.7% 48.7% at 62.29% 33.22%, rgba(0, 37, 44, 0.2) 0%, rgba(0, 37, 44, 0.94) 75%);"></div>
    <div class="container style-two position-relative z-1">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="page-title fw-bold text-white mb-15">{{ $title }}</h1>
                <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
                    @foreach ($crumbs as $crumb)
                        <li class="fs-xxl-18 {{ $loop->last ? 'text_secondary' : '' }}">
                            @if (! $loop->first)/ @endif
                            @if (! empty($crumb['url']) && ! $loop->last)
                                <a href="{{ $crumb['url'] }}" class="text-gray link-hover-secondary">{{ $crumb['label'] }}</a>
                            @else
                                {{ $crumb['label'] }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
