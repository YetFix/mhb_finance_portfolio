{{--
    Stylesheets. Every local file carries ?v=<modified time> so browsers can cache it for a year
    (see public/.htaccess) and still pick up changes immediately after a deploy.
    Removed (unused by the current pages): swiper, scrollcue, dark-theme, the full Remix Icon set.
--}}
@php($v = fn (string $path) => asset($path) . '?v=' . @filemtime(public_path($path)))
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400..700&family=Rethink+Sans:wght@500..800&family=Fraunces:ital,opsz,wght@0,9..144,300..600;1,9..144,300..600&display=swap">
<link rel="stylesheet" href="{{ $v('frontend/assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ $v('frontend/assets/css/remixicon-subset.css') }}">
<link rel="stylesheet" href="{{ $v('frontend/assets/css/header.css') }}">
<link rel="stylesheet" href="{{ $v('frontend/assets/css/style.css') }}">
<link rel="stylesheet" href="{{ $v('frontend/assets/css/footer.css') }}">
<link rel="stylesheet" href="{{ $v('frontend/assets/css/responsive.css') }}">
<link rel="stylesheet" href="{{ $v('frontend/assets/css/custom.css') }}">
@if (session()->has('toastr::messages') || $errors->any())
    <link rel="stylesheet" href="{{ $v('frontend/assets/css/toastr.min.css') }}">
@endif
