<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title')
            @yield('title') - {{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
    </title>

    {{-- Google Font Roboto --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <!-- Script VITE-->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    style="
    background-image: url('{{ asset('images/wave-haikei.svg') }}');
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;">
    {{-- Header --}}
    <x-users.partials.header />

    {{-- Content --}}
    <main class="min-h-screen overflow-hidden font-sans px-3 py-3 ">

        <x-users.ui.flash-message />

        @yield('content-user')
    </main>

    {{-- Footer --}}
    <x-users.partials.footers />

</body>

</html>
