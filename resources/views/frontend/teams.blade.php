@extends('frontend.layouts.master')
@section('title', 'Our Team | ' . config('company.full_name'))
@section('meta_description', 'Meet the MHBCon team: Chartered Accountants and advisers specialising in accounting, tax, VAT and corporate compliance.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Our Team', 'bg' => 'br-6.webp'])

    <!-- Teams Section Start -->
    <section class="container style-one pt-120 pb-120">
        @include('frontend.partials.section-head', [
            'eyebrow' => 'Our people',
            'title' => 'The team behind <em>your numbers</em>',
            'lead' => 'Accountants and advisers who combine technical knowledge with practical business understanding.',
        ])
        <div class="row g-4 justify-content-center">
            @forelse ($teams as $member)
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <article class="tm-card">
                        <div class="tm-card__photo">
                            <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" loading="lazy">
                        </div>
                        <div class="tm-card__body">
                            <h3 class="tm-card__name">{{ $member->name }}</h3>
                            @if ($member->designation)
                                <p class="tm-card__role">{{ $member->designation }}</p>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="ui-card empty-state">
                        <span class="ui-icon"><i class="ri-team-line"></i></span>
                        <h3>Team profiles coming soon</h3>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
    <!-- Teams Section End -->
@endsection
