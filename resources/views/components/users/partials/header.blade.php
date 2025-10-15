<header class=" bg-white border-b sticky top-0 z-[999] shadow transition-transform duration-200" x-data="{
    sidebarOpen: false,
    dropdownOpen: false,
    lastScroll: 0,
    hidden: false
}"
    x-init="window.addEventListener('scroll', () => {
        let currentScroll = window.pageYOffset
        if (currentScroll > lastScroll && currentScroll > 50) {
            hidden = true
        } else {
            hidden = false
        }
        lastScroll = currentScroll
    })"
    x-effect="
        if(sidebarOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
     "
    :class="{ '-translate-y-full': hidden, 'translate-y-0': !hidden }">
    <div class="max-w-lg mx-auto px-6 py-1">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <x-brand size="sm" :showIcon="false" subtitle="Bertaqwa, Mandiri & Ceria" href="{{ url('#') }}" />

            {{-- Desktop Navigation --}}
            <nav class="hidden md:flex items-center gap-6 text-sm text-white">
                <a href="{{ route('user.home.view') }}"
                    class="{{ request()->routeIs('user.home.view') ? 'font-bold border-b' : 'hover:underline' }}">
                    Home
                </a>
                <a href="{{ route('user.about.view') }}"
                    class="{{ request()->routeIs('user.about.view') ? 'font-bold border-b' : 'hover:underline' }}">
                    Tentang
                </a>
            </nav>

            {{-- User Menu --}}
            <div class="flex items-center gap-4">
                @auth
                    <div class="relative hidden md:block">
                        <button @click="dropdownOpen = !dropdownOpen"
                            class="w-10 h-10 rounded-full overflow-hidden border-2 border-white focus:outline-none">
                            @if (Auth::user()->profile_photo_url)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="Avatar"
                                    class="object-cover w-full h-full" />
                            @else
                                <span
                                    class="flex items-center justify-center w-full h-full bg-gray-200 text-gray-700 font-bold">
                                    {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => substr($w, 0, 1))->join('') }}
                                </span>
                            @endif
                        </button>

                        {{-- Dropdown --}}
                        <div x-show="dropdownOpen" @click.outside="dropdownOpen = false" x-transition
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-50">
                            <div class="p-4 border-b">
                                <p class="font-semibold text-gray-700">{{ Auth::user()->name }}</p>
                            </div>
                            <ul>
                                <li>
                                    <a href="{{ route('user.profile.show') }}"
                                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        Profil
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                            Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="hidden md:flex gap-2">
                        <x-users.ui.user-button href="{{ route('login') }}" size="sm">Masuk</x-users.ui.user-button>
                        <x-users.ui.user-button href="{{ route('register') }}" variant="outline"
                            size="sm">Daftar</x-users.ui.user-button>
                    </div>
                @endauth

                {{-- Mobile Toggle --}}
                <button @click="sidebarOpen = true"
                    class="md:hidden p-2 rounded bg-white text-gray-800 hover:text-emerald-800 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Backdrop --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
        class="fixed h-screen inset-0 bg-black/35 z-10 transition-opacity duration-300"></div>

    {{-- Sidebar Mobile --}}
    <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed top-0 left-0 w-2/3 min-h-screen bg-white shadow-lg z-50 transform transition-transform p-6">
        {{-- BRAND SIDEBAR MOBILE --}}
        <div class="mb-4">
            <x-brand size="sm" :showIcon="false" subtitle="Belajar & Ceria Bersama" href="{{ url('#') }}" />
        </div>

        <nav class="flex-col flex space-y-4">
            <a href="{{ route('user.home.view') }}"
                class="{{ request()->routeIs('user.home.view') ? 'bg-emerald-600 text-white font-semibold px-4 py-2 rounded-lg' : 'text-gray-800 hover:underline' }}">
                Home
            </a>
            <a href="{{ route('user.about.view') }}"
                class="{{ request()->routeIs('user.about.view') ? 'bg-emerald-600 text-white font-semibold px-4 py-2 rounded-lg' : 'text-gray-800 hover:underline' }}">
                Tentang
            </a>
        </nav>

        @auth
            <div class="mt-6 border-t pt-4 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full overflow-hidden border">
                        @if (Auth::user()->profile_photo_url)
                            <img src="{{ Auth::user()->profile_photo_url }}" alt="Avatar"
                                class="object-cover w-full h-full" />
                        @else
                            <span
                                class="flex items-center justify-center w-full h-full bg-gray-200 text-gray-700 font-bold">
                                {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => substr($w, 0, 1))->join('') }}
                            </span>
                        @endif
                    </div>
                    <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                </div>

                <x-users.ui.user-button class="w-full" variant="outline" href="{{ route('user.profile.show') }}">
                    Profil Saya
                </x-users.ui.user-button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-users.ui.user-button class="w-full" type="submit" variant="primary">
                        Keluar
                    </x-users.ui.user-button>
                </form>
            </div>
        @else
            <div class="mt-6 space-y-4">
                <x-users.ui.user-button class="w-full" href="{{ route('login') }}">Masuk</x-users.ui.user-button>
                <x-users.ui.user-button class="w-full" href="{{ route('register') }}"
                    variant="outline">Daftar</x-users.ui.user-button>
            </div>
        @endauth
    </div>
</header>
