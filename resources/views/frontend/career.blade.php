@extends('frontend.layouts.master')
@section('title', 'Career | ' . config('company.full_name'))
@section('meta_description', 'Current job openings at MHBCon – Business Consultancy, Dhaka. Download the circular and apply.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Career', 'bg' => 'br-8.webp'])

    <!-- Career Section Start -->
    <section class="container style-one pt-120 pb-120">
        @include('frontend.partials.section-head', [
            'eyebrow' => 'Careers',
            'title' => 'Grow your career <em>with us</em>',
            'lead' => 'Join a team that turns complex financial and regulatory matters into clear, practical business solutions.',
        ])
        <div class="row justify-content-center">
            <div class="col-xl-9">
                @forelse ($careers as $career)
                    @php($closed = $career->deadline && $career->deadline->endOfDay()->isPast())
                    <article @class(['jb-row', 'jb-row--closed' => $closed])>
                        <div class="jb-row__main">
                            <h3 class="jb-row__title">{{ $career->title }}</h3>
                            <ul class="jb-row__meta">
                                <li class="jb-row__status"><span class="jb-row__dot"></span>{{ $closed ? 'Applications closed' : 'Accepting applications' }}</li>
                                @if ($career->deadline)
                                    <li><i class="ri-calendar-line"></i> Apply by {{ $career->deadline->format('d M Y') }}
                                        @if (! $closed)
                                            @php($days = (int) now()->startOfDay()->diffInDays($career->deadline->startOfDay()))
                                            <span class="jb-row__left">· {{ $days === 0 ? 'last day' : $days . ' ' . \Illuminate\Support\Str::plural('day', $days) . ' left' }}</span>
                                        @endif
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <a href="{{ asset('storage/' . $career->circular) }}" target="_blank" rel="noopener" class="jb-row__btn">View circular <i class="ri-arrow-right-up-line"></i></a>
                    </article>
                @empty
                    <div class="ui-card empty-state">
                        <span class="ui-icon"><i class="ri-briefcase-4-line"></i></span>
                        <h3>No open positions right now</h3>
                        <p class="text-para mb-0">Please check back later.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- Career Section End -->
@endsection
