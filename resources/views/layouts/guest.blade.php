<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!--favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/front-new/img/favicons/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" {{ asset('assets/front-new/img/favicons/favicon-16x16.png') }}>
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">
    <meta property="og:title" content="OCTAnet - Internet Service Provider">
    <meta property="og:description" content="Lengkapi data verifikasi untuk bergabung menjadi agen resmi OCTAnet.">
    <meta property="og:image" content="{{ asset('assets/front-new/img/logo-octanet.png') }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!--title-->
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!--build:css-->
    <link id="theme-style" href="{{ asset('assets/front/css/main.css') }}" as="style" rel="stylesheet" />
    <link id="theme-dynamic" href="" as="style" rel="stylesheet" />
    <!-- endbuild -->

    @stack('styles')

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="antialiased">

    <!-- Page Content -->
    <div class="main bg-gradient-to-t from-red-500 to-black">
        {{ $slot }}
    </div>

    @stack('scripts')
</body>

</html>
