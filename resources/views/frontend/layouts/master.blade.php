<!DOCTYPE html>
<html lang="en" class="theme-light">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        @include('frontend.partials.seo')

        <!-- Link of CSS files -->
        @include('frontend.layouts.helpers.css')
        <link rel="icon" type="image/png" href="{{ asset('frontend/assets/img/logos/favicon-64.png') }}">
        @stack('head')
    </head>
    <body>

        <div id="smooth-wrapper">
            <div id="smooth-content">

                <div class="bg-albastor position-relative z-1">
                    <!-- Navbar Area Start -->
                    @include('frontend.layouts.partials.header')
                    <!-- Navbar Area End -->

                   @yield('content')
                </div>

                <!-- Footer Section Start -->
                @include('frontend.layouts.partials.footer')
                <!-- Footer End -->

            </div>
        </div>
        <!-- Back to Top -->
        <div id="progress-wrap" class="progress-wrap style-one">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
              <path id="progress-path" d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
            </svg>
        </div>

        <!-- Link of JS files -->
        @include('frontend.layouts.helpers.scripts')
    </body>
</html>