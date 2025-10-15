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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans">

    <div class="relative min-h-screen bg-cover bg-center"
        style="background-image: url('{{ asset('images/bg-image-student.jpg') }}')">

        <!-- Overlay gelap -->
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>

        <!-- Konten di atas overlay -->
        <div class="relative z-10 flex items-center justify-center min-h-screen p-6">
            <x-users.ui.flash-message />
            {{ $slot }}
        </div>
    </div>


</body>

</html>
