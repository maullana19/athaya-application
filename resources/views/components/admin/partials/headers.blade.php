<nav class="sticky top-0 z-10 bg-white flex items-center justify-between border-b border-outline px-4 py-2 shadow-sm"
    aria-label="top navibation bar">

    <div class="flex items-center gap-3">
        <!-- sidebar toggle button for small screens  -->
        <button type="button" class="md:hidden inline-block" x-on:click="sidebarIsOpen = true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-5"
                aria-hidden="true">
                <path
                    d="M0 3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5-1v12h9a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1zM4 2H2a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h2z" />
            </svg>
            <span class="sr-only">sidebar toggle</span>
        </button>

        <!-- sidebar toggle button (desktop mini/full) -->
        <button type="button"
            class="hidden md:inline-block mr-2 bg-gray-100 border rounded-lg p-1 hover:bg-gray-300 hover:shadow"
            x-on:click="sidebarIsMini = !sidebarIsMini">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24">
                <path fill="currentColor" fill-rule="evenodd" d="M3 16h18v2H3zm0-5h18v2H3zm0-5h18v2H3z" />
            </svg>
        </button>


        <!-- breadcrumbs  -->
        <x-admin.ui.breadcrumbs :items="$breadcrumbs ?? []" />
    </div>




    <!-- Profile Menu  -->
    <div x-data="{ userDropdownIsOpen: false }" class="relative bg-gray-50 border rounded-lg"
        x-on:keydown.esc.window="userDropdownIsOpen = false">
        <button type="button"
            class="flex w-full items-center rounded-radius gap-2 p-2 text-left focus-visible:outline-2 focus-visible:outline-offset-2"
            x-bind:class="userDropdownIsOpen ? 'bg-primary/10 dark:bg-primary-dark/10' : ''" aria-haspopup="true"
            x-on:click="userDropdownIsOpen = ! userDropdownIsOpen" x-bind:aria-expanded="userDropdownIsOpen">
            <img src="{{ asset('/images/logos/user-profile-default.jpg') }}" class="size-8 object-cover rounded-radius"
                alt="avatar" aria-hidden="true" />
            <div class="hidden md:flex flex-col">
                <span class="text-sm font-bold">{{ Auth::user()->name }}</span>
                <span class="text-xs" aria-hidden="true">{{ Auth::user()->email }}</span>
                <span class="sr-only">profile settings</span>
            </div>
        </button>

        <!-- menu -->
        <div x-cloak x-show="userDropdownIsOpen"
            class="absolute top-14 right-0 z-20 h-fit w-48 border divide-y divide-outline bg-white rounded shadow"
            role="menu" x-on:click.outside="userDropdownIsOpen = false"
            x-on:keydown.down.prevent="$focus.wrap().next()" x-on:keydown.up.prevent="$focus.wrap().previous()"
            x-transition="" x-trap="userDropdownIsOpen">

            <div class="flex flex-col py-1.5">
                <a href="{{ route('admin.profile.edit', Auth::user()->id) }}"
                    class="flex items-center gap-2 px-2 py-1.5 text-sm font-medium underline-offset-2 focus-visible:underline focus:outline-hidden "
                    role="menuitem">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                        class="size-5 shrink-0" aria-hidden="true">
                        <path
                            d="M10 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.465 14.493a1.23 1.23 0 0 0 .41 1.412A9.957 9.957 0 0 0 10 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 0 0-13.074.003Z" />
                    </svg>
                    <span>Profile</span>
                </a>
            </div>

            <div class="flex flex-col py-1.5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2 px-2 py-1.5 text-sm font-medium underline-offset-2 focus-visible:underline focus:outline-hidden ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h7v2H5v14h7v2zm11-4l-1.375-1.45l2.55-2.55H9v-2h8.175l-2.55-2.55L16 7l5 5z" />
                        </svg>
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </div>
</nav>
