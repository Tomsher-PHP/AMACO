@php
    $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
    $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);
    $dir = $isAr ? 'rtl' : 'ltr';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">

<head>
    <meta charset="UTF-8" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    {!! \Artesaos\SEOTools\Facades\SEOTools::generate() !!}
    <link rel="stylesheet" href="https://use.typekit.net/thb1fww.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800&display=swap">
    @vite(['resources/css/frontend.css', 'resources/js/frontend.js'])
    @stack('styles')
    <style>
        .enquiry-error{
            color: #af0000;
            font-size: 1rem;
            margin-top: 0.575rem;
        }

        .career-error{
            color: #af0000;
            font-size: 1rem;
            margin-top: 0.575rem;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col justify-between">

    @include('frontend.inc.header')

    <main>
        @yield('content')
    </main>

    @include('frontend.inc.footer')

    @stack('scripts')
</body>

</html>
