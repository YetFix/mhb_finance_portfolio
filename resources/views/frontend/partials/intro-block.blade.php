{{--
    About introduction: slogan headline + description + key facts + CEO signature.
    Params: $text (the description; first sentence is shown larger), $link (bool: show "Read our story").
--}}
@php
    $company = config('company');
    $text = trim($text);
    $split = preg_split('/(?<=\.)\s+/', $text, 2);
    $first = $split[0];
    $rest = $split[1] ?? null;
    $firstHtml = \Illuminate\Support\Str::replaceFirst(e($company['full_name']), '<strong>' . e($company['full_name']) . '</strong>', e($first));
    $ceo = $company['ceo'];
    $initials = collect(explode(' ', \Illuminate\Support\Str::before($ceo['name'], ',')))
        ->reject(fn ($w) => str_ends_with($w, '.'))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
    $slogan = collect(preg_split('/(?<=\.)\s+/', $company['slogan']));
@endphp
<div class="intro-block">
    <div class="row g-4 g-lg-5">
        <div class="col-lg-5">
            <div class="intro-block__aside">
                <span class="eyebrow">About MHBCon</span>
                <h2 class="intro-block__title">
                    @foreach ($slogan as $line)
                        @if ($loop->last)<em>{{ $line }}</em>@else{{ $line }}<br>@endif
                    @endforeach
                </h2>
                <div class="intro-block__sign">
                    <span class="intro-block__avatar">{{ $initials }}</span>
                    <span>
                        <strong>{{ $ceo['name'] }}</strong>
                        <small>{{ $ceo['title'] }} · {{ $ceo['role'] }}</small>
                        @if (! empty($ceo['email']))
                            <a href="mailto:{{ $ceo['email'] }}" class="intro-block__mail">{{ $ceo['email'] }}</a>
                        @endif
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="intro-block__body">
                <p class="intro-block__lead">{!! $firstHtml !!}</p>
                @if ($rest)
                    <p class="intro-block__text">{{ $rest }}</p>
                @endif
                <ul class="intro-block__facts list-unstyled">
                    <li><i class="ri-stack-line"></i><span><strong>{{ \App\Models\Service::count() ?: 10 }} core services</strong>Accounting to company affairs</span></li>
                    <li><i class="ri-award-line"></i><span><strong>CA-led practice</strong>Led by a Chartered Accountant</span></li>
                    <li><i class="ri-map-pin-2-line"></i><span><strong>Motijheel, Dhaka</strong>Serving clients across Bangladesh</span></li>
                </ul>
                @if ($link ?? false)
                    <a href="{{ route('about') }}" class="link-arrow">Read our story <i class="ri-arrow-right-line"></i></a>
                @endif
            </div>
        </div>
    </div>
</div>
