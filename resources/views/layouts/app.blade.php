<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>
        @hasSection('title')
            @yield('title') - {{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
    </title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="{{ asset('tailadmin/build/style.css') }}" rel="stylesheet">

</head>

<body x-data="{ page: 'ecommerce', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }" x-init="darkMode = JSON.parse(localStorage.getItem('darkMode'));
$watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))" :class="{ 'dark bg-gray-900': darkMode === true }">

    {{-- Loaders --}}
    <div x-show="loaded" x-init="window.addEventListener('DOMContentLoaded', () => { setTimeout(() => loaded = false, 200) })"
        class="fixed left-0 top-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black">
        <div class="h-16 w-16 animate-spin rounded-full border-4 border-solid border-brand-500 border-t-transparent">
        </div>
    </div>

    <div class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        <x-admin.partials.sidebar />

        {{-- Content --}}
        <div class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto">
            {{-- Button Menu Mobile --}}
            <div @click="sidebarToggle = false" :class="sidebarToggle ? 'block lg:hidden' : 'hidden'"
                class="fixed w-full h-screen z-9 bg-gray-900/50"></div>

            {{-- Header --}}
            <x-admin.partials.header />

            <main>
                <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">

                    {{-- Notification --}}
                    <div>
                        @if (session('success'))
                            <x-alert variant="success" title="Sukses" message="{{ session('success') }}"></x-alert>
                        @endif


                        @if (session('error'))
                            <x-alert variant="error" title="Gagal" message="{{ session('error') }}"></x-alert>
                        @endif
                    </div>


                    {{-- Main Content --}}
                    @yield('content')

                </div>
            </main>
        </div>
    </div>

    {{-- SCRIPTS  --}}
    <script defer src="{{ asset('tailadmin/build/bundle.js') }}"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>

</body>

</html>
