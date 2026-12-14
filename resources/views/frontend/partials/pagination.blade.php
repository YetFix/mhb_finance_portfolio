{{-- Site-styled pager. Usage: @include('frontend.partials.pagination', ['paginator' => $items]) — renders nothing on a single page. --}}
@if ($paginator->hasPages())
    @push('head')
        @if ($paginator->previousPageUrl())<link rel="prev" href="{{ $paginator->previousPageUrl() }}">@endif
        @if ($paginator->nextPageUrl())<link rel="next" href="{{ $paginator->nextPageUrl() }}">@endif
    @endpush
    <nav class="pager" aria-label="Pages">
        @if ($paginator->onFirstPage())
            <span class="pager__btn is-disabled" aria-hidden="true"><i class="ri-arrow-left-line"></i></span>
        @else
            <a class="pager__btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"><i class="ri-arrow-left-line"></i></a>
        @endif

        @foreach ($paginator->linkCollection()->slice(1, -1) as $link)
            @if ($link['url'] === null)
                <span class="pager__gap" aria-hidden="true">…</span>
            @elseif ($link['active'])
                <span class="pager__num is-active" aria-current="page">{{ $link['label'] }}</span>
            @else
                <a class="pager__num" href="{{ $link['url'] }}" aria-label="Page {{ $link['label'] }}">{{ $link['label'] }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pager__btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"><i class="ri-arrow-right-line"></i></a>
        @else
            <span class="pager__btn is-disabled" aria-hidden="true"><i class="ri-arrow-right-line"></i></span>
        @endif
    </nav>
@endif
