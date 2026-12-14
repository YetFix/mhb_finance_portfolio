@extends('frontend.layouts.master')
@section('title', 'Library | ' . config('company.full_name'))
@section('meta_description', 'Free guides, circulars and reference documents on accounting, tax, VAT and company compliance in Bangladesh.')
@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Library', 'bg' => 'br-9.webp'])

    <!-- Library Section Start -->
    <section class="container style-one pt-120 pb-90">
        @include('frontend.partials.section-head', [
            'eyebrow' => 'Resources',
            'title' => 'Library &amp; <em>downloads</em>',
            'lead' => 'Guides, circulars and reference documents you can view or download.',
        ])
        @forelse ($libraries as $category => $items)
            <div class="library-group mb-45">
                <div class="d-flex align-items-center gap-3 mb-20">
                    <h3 class="library-group__title mb-0">{{ $category ?: 'General' }}</h3>
                    @php($total = $counts[$category] ?? $items->count())
                    <span class="ui-badge">{{ $total }} {{ \Illuminate\Support\Str::plural('file', $total) }}</span>
                </div>
                <div class="row g-3">
                    @foreach ($items as $item)
                        @php($ext = strtoupper(pathinfo($item->file, PATHINFO_EXTENSION)) ?: 'FILE')
                        <div class="col-lg-6">
                            <div class="ui-card ui-card--hover doc-row position-relative d-flex align-items-center gap-3">
                                <span class="ui-icon ui-icon--dark mb-0"><i class="{{ $ext === 'PDF' ? 'ri-file-pdf-2-line' : 'ri-file-text-line' }}"></i></span>
                                <div class="flex-grow-1 min-w-0">
                                    <h4 class="doc-row__title mb-1" lang="{{ \App\Support\Lang::detect($item->title) }}"><a href="{{ asset('storage/' . $item->file) }}" target="_blank" rel="noopener" class="text-title stretched-link">{{ $item->title }}</a></h4>
                                    <span class="ui-badge">{{ $ext }}</span>
                                </div>
                                <span class="link-arrow flex-shrink-0">Open <i class="ri-arrow-right-up-line"></i></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="ui-card empty-state">
                <span class="ui-icon"><i class="ri-folder-open-line"></i></span>
                <h3>No resources yet</h3>
                <p class="text-para mb-0">Documents will appear here once they are published.</p>
            </div>
        @endforelse
        @include('frontend.partials.pagination', ['paginator' => $files])
    </section>
    <!-- Library Section End -->
@endsection
