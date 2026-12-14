{{-- "Who we serve": heading on the left, editorial numbered list on the right. Optional $sectionId, $class. --}}
<section @class(['aud-area', $class ?? '']) id="{{ $sectionId ?? 'who-we-serve' }}">
    <div class="container style-one">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <div class="aud-intro">
                    @include('frontend.partials.section-head', [
                        'eyebrow' => 'Who we serve',
                        'title' => 'From first idea to <em>established enterprise</em>',
                        'lead' => 'Whatever stage your business is at, we bring the accounting, tax and compliance support that fits it.',
                        'align' => 'start',
                        'class' => 'mb-0',
                    ])
                    <a href="{{ route('contact') }}#contact-form" class="sh-cta sh-cta--dark aud-intro__cta">Discuss your needs <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
            <div class="col-lg-7">
                <ol class="aud-list">
                    @foreach (config('company.audiences') as $audience)
                        <li>
                            <a href="{{ route('contact') }}#contact-form" class="aud-row">
                                <span class="aud-row__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="aud-row__body">
                                    <span class="aud-row__title">{{ $audience['title'] }}</span>
                                    <span class="aud-row__text">{{ $audience['text'] }}</span>
                                </span>
                                <span class="aud-row__go" aria-hidden="true"><i class="ri-arrow-right-up-line"></i></span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>
