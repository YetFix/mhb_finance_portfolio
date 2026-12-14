{{-- "Why MHBCon" points. Params: $cols (2 or 3, default 3), $dark (bool: glass cards for dark bands). --}}
<div @class(['why-grid', 'why-grid--' . ($cols ?? 3), 'why-grid--dark' => $dark ?? false])>
    @foreach (config('company.why') as $why)
        <article class="why-cell">
            <div class="why-cell__head">
                <span class="why-cell__icon"><i class="{{ $why['icon'] }}" aria-hidden="true"></i></span>
                <span class="why-cell__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h3 class="why-cell__title">{{ $why['title'] }}</h3>
            <p class="why-cell__text mb-0">{{ $why['text'] }}</p>
        </article>
    @endforeach
</div>
