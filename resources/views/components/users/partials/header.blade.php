<header class="bg-emerald-600  sticky top-0 shadow z-50" x-data="{ open: false }">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-1">
        <div class="flex h-16 items-center justify-between">

            {{-- Logo --}}
            <x-brand size="md" :showIcon="false" subtitle="Kalideres, Jakarta Barat" href="{{ url('/') }}" />

            {{-- Desktop Menu --}}
            <div class="md:flex md:items-center md:gap-12">

                {{-- Navigation Links --}}
                <nav aria-label="Global" class="hidden md:block text-gray-50">
                    <ul class="flex items-center gap-6 text-sm">
                        <li>
                            <a href="{{ route('user.home.view') }}"
                                class="{{ request()->routeIs('user.home.view') ? 'border-b font-bold' : '' }}">
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user.about.view') }}"
                                class="{{ request()->routeIs('user.about.view') ? 'border-b font-bold' : '' }}">
                                Tentang
                            </a>
                        </li>
                        <li>
                            <a href="#">Kegiatan</a>
                        </li>
                    </ul>
                </nav>

                {{-- Authenticated User --}}
                @auth
                    <div class="hidden md:block relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen"
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-gray-300 bg-gray-200 text-gray-700 font-semibold focus:outline-none">
                            @if (Auth::user()->profile_photo_url)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="User Avatar"
                                    class="w-10 h-10 object-cover rounded-full" />
                            @else
                                {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => substr($w, 0, 1))->join('') }}
                            @endif
                        </button>

                        {{-- Dropdown --}}
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition
                            class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg z-50">
                            <div class="p-4 border-b">
                                <p class="font-semibold text-gray-700">{{ Auth::user()->name }}</p>
                            </div>
                            <ul>
                                <li>
                                    <a href="{{ route('user.profile.show') }}"
                                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        Profile
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    {{-- Guest User --}}
                    <div class="hidden md:flex gap-2">
                        <x-users.ui.user-button href="{{ route('login') }}" size="sm">
                            Masuk
                        </x-users.ui.user-button>
                        <x-users.ui.user-button href="{{ route('register') }}" variant="outline" size="sm">
                            Daftar
                        </x-users.ui.user-button>
                    </div>
                @endauth

                {{-- Mobile Toggle --}}
                <div class="block md:hidden">
                    <button onclick="document.getElementById('sidebar-mobiles').classList.toggle('-translate-x-full')"
                        class="rounded bg-gray-100 p-2 text-emerald-600 transition hover:text-emerald-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-transition id="sidebar-mobiles"
            class="fixed top-0 left-0 w-2/3 h-screen shadow-lg p-6 border-r  bg-gray-50 rounded-b-lg transform -translate-x-full transition-transform duration-300 ease-in-out">
            <div class="flex flex-col">
                <div class="mb-4">
                    <a href="/" class="text-emerald-600 font-bold">
                        Paud Athaya
                    </a>
                </div>

                <div class="space-y-4 flex flex-col mb-4">
                    <a href="{{ route('user.home.view') }}"
                        class="{{ request()->routeIs('user.home.view')
                            ? 'font-semibold bg-emerald-600 w-full px-4 py-2 rounded-xl text-white'
                            : 'text-gray-800' }}">
                        Home
                    </a>

                    <a href="{{ route('user.about.view') }}"
                        class="{{ request()->routeIs('user.about.view')
                            ? 'font-semibold bg-emerald-600 w-full px-4 py-2 rounded-xl text-white'
                            : 'text-gray-800' }}">
                        Tentang
                    </a>

                </div>

                @auth
                    <div class="border-t pt-2 flex flex-col items-start gap-3 w-full">
                        <div
                            class="flex items-center justify-center border w-14 h-14 bg-emerald-400 rounded-full text-gray-700 font-semibold">
                            @if (Auth::user()->profile_photo_url)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="User Avatar"
                                    class="w-10 h-10 object-cover rounded-full " />
                            @else
                                {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => substr($w, 0, 1))->join('') }}
                            @endif
                        </div>

                        <div class="flex flex-col w-full space-y-5">
                            <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>


                            <x-users.ui.user-button class="w-full" variant="outline"
                                href="{{ route('user.profile.show') }}">
                                Profil Saya
                            </x-users.ui.user-button>




                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-users.ui.user-button class="w-full" type="submit" variant="primary">
                                    Keluar
                                </x-users.ui.user-button>
                            </form>


                        </div>
                    </div>
                @else
                    <div class="flex flex-col gap-4 mt-2 bg-white">
                        <x-users.ui.user-button href="{{ route('login') }}">
                            Masuk
                        </x-users.ui.user-button>
                        <x-users.ui.user-button href="{{ route('register') }}" variant="outline">
                            Daftar
                        </x-users.ui.user-button>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>
