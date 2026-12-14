{{--
    Scripts. Only what the pages use: the mobile menu (megamenu.js) and site.js (sticky header,
    back-to-top). Page-specific scripts are pushed to the 'scripts' stack (e.g. the gallery lightbox).
    jQuery + toastr load only when there is a flash message or validation error to show.
--}}
@php($v = fn (string $path) => asset($path) . '?v=' . @filemtime(public_path($path)))
<script src="{{ $v('frontend/assets/js/megamenu.js') }}" defer></script>
<script src="{{ $v('frontend/assets/js/site.js') }}" defer></script>
@stack('scripts')

@if (session()->has('toastr::messages') || $errors->any())
    <script src="{{ $v('frontend/assets/js/jquery.min.js') }}"></script>
    <script src="{{ $v('frontend/assets/js/toastr.min.js') }}"></script>
    {!! Toastr::message() !!}
    @if ($errors->any())
        <script>
            @foreach ($errors->all() as $error)
                toastr.error(@json($error));
            @endforeach
        </script>
    @endif
@endif
