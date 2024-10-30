<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Dashboard - NU Mart">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="theme-color" content="#039855">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black">
        <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags-->
        <!-- Title-->
        <title>@yield('title') - NU Mart</title>

        @include('user.layouts.sections.styles')

        @stack('styles')

        @stack('head-scripts')

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body>
        <!-- Preloader-->
        <div class="preloader d-flex align-items-center justify-content-center" id="preloader">
            <div class="spinner-grow text-primary" role="status">
                <div class="sr-only">Loading...</div>
            </div>
        </div>

        <!-- Internet Connection Status-->
        <div class="internet-connection-status" id="internetStatus"></div>

        <!-- Side Bar -->
        @include('user.layouts.sections.sidebar')

        <!-- Header -->
        @include('user.layouts.sections.header-profile')

        <!-- Content-->
        @yield('content')

        <!-- Footer Nav-->
        @include('user.layouts.sections.footer')

        <!-- All JavaScript Files-->
        @include('user.layouts.sections.scripts')

        @stack('scripts')

    </body>

</html>
