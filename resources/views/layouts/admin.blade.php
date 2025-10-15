<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Paud Athaya')</title>

    <!-- Script VITE-->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <div x-data="{ sidebarIsOpen: false, sidebarIsMini: false }" class="relative flex w-full flex-col md:flex-row">
        <!-- This allows screen readers to skip the sidebar and go directly to the main content. -->
        <a class="sr-only" href="#main-content">skip to the main content</a>

        <!-- dark overlay for when the sidebar is open on smaller screens  -->
        <div x-cloak x-show="sidebarIsOpen" class="fixed inset-0 z-20 bg-black/30 backdrop-blur-xs md:hidden"
            aria-hidden="true" x-on:click="sidebarIsOpen = false" x-transition.opacity></div>

        <x-admin.partials.sidebars />

        <!-- top navbar & main content  -->
        <div class="h-svh w-full overflow-y-auto transition-all duration-300 "
            :class="sidebarIsMini ? 'md:ml-0' : 'md:ml-0'">

            <x-admin.partials.headers />

            <!-- main content  -->
            <div id="main-content" class="p-4 bg-gray-200">
                <div class="overflow-y-auto ">

                    <x-toast />

                    @yield('content')
                </div>
            </div>

        </div>
    </div>

    @stack('scripts')
</body>

</html>
