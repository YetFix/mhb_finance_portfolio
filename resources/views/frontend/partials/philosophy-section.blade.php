{{-- "Our Service Philosophy": static six-step process, shared by home and about. Optional $sectionId. --}}
@php
    $steps = config('company.philosophy');
    [$headline, $lead] = config('company.philosophy_text');
@endphp
<section class="process-area pt-120 pb-120" @isset($sectionId) id="{{ $sectionId }}" @endisset>
    <div class="container style-one">
        <div class="process-panel bg_primary round-20">
            <div class="row align-items-end process-head">
                <div class="col-lg-7">
                    <span class="process-eyebrow">Our Service Philosophy</span>
                    <h2 class="process-title">{{ $headline }}</h2>
                </div>
                <div class="col-lg-5">
                    <p class="process-lead mb-0">{{ $lead }}</p>
                </div>
            </div>

            <ol class="process-steps list-unstyled mb-0">
                @foreach ($steps as $i => $step)
                    <li class="process-step">
                        <div class="process-node">
                            <i class="{{ $step['icon'] }}" aria-hidden="true"></i>
                        </div>
                        <div class="process-body">
                            <span class="process-num">Step {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="process-name">{{ $step['title'] }}</h3>
                            <p class="process-text mb-0">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
