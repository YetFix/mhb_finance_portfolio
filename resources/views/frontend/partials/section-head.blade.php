{{--
    Section header: eyebrow label + serif title + optional lead.
    Params: $title (HTML allowed: wrap a word in <em> for the accent), optional $eyebrow, $lead,
            $align ('center' | 'start', default center), $dark (bool), $class.
--}}
<div @class([
    'sec-head',
    'text-center' => ($align ?? 'center') === 'center',
    'sec-head--dark' => $dark ?? false,
    $class ?? '',
])>
    @if (! empty($eyebrow))
        <span class="eyebrow">{{ $eyebrow }}</span>
    @endif
    <h2 class="sec-title">{!! $title !!}</h2>
    @if (! empty($lead))
        <p class="sec-lead">{{ $lead }}</p>
    @endif
</div>
