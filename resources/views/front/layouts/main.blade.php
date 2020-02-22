<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="author" content="VPN Beaver">
        @yield('meta')

        <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/png">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Shadows+Into+Light">
        <link rel="stylesheet" href="{{ asset('assets/css/front.css') }}">
    </head>

    <body class="bg-dark bg-noise">
        {!! \App\Setting::get('body_prepend') !!}

        @yield('main')

        @include('front.partials.footer')
        <script src="{{ asset('assets/js/front.js') }}"></script>

        {!! \App\Setting::get('body_append') !!}
    </body>
</html>
