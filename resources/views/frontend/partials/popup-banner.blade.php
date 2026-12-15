{{--
    Occasional pop-up banner (admin: Website > Popup banner). popup.js opens it once per visit;
    the image is only downloaded when it is going to be shown.
--}}
<dialog class="popup-banner" id="popup-banner" aria-label="Announcement" data-version="{{ $banner->version }}">
    <div class="popup-banner__box">
        <button type="button" class="popup-banner__close" aria-label="Close"><i class="ri-close-line" aria-hidden="true"></i></button>
        <img class="popup-banner__img" data-src="{{ asset('storage/' . $banner->image) }}" alt="Announcement from {{ config('company.name') }}">
    </div>
</dialog>

@push('scripts')
    <script src="{{ asset('frontend/assets/js/popup.js') }}?v={{ @filemtime(public_path('frontend/assets/js/popup.js')) }}" defer></script>
@endpush
