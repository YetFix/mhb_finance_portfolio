@extends('frontend.layouts.master')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Our Team', 'bg' => 'br-6.jpg'])

    <!-- Teams Section Start -->
    <div class="container style-one pt-120 pb-120">
        <div class="row justify-content-center">
            @forelse ($teams as $member)
                <div class="col-xxl-3 col-lg-4 col-md-6 mb-30 text-center">
                    <div class="case-img img-container position-relative overflow-hidden round-20 mb-20">
                        <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" class="round-20 w-100 h-100 object-fit-cover">
                    </div>
                    <h3 class="fs-24 mb-8">{{ $member->name }}</h3>
                    <p class="fs-xxl-18 text_secondary mb-0">{{ $member->designation }}</p>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="fs-xxl-18 text-title mb-0">No team members have been added yet.</p>
                </div>
            @endforelse
        </div>
    </div>
    <!-- Teams Section End -->
@endsection
