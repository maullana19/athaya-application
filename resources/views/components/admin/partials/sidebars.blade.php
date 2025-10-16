 <nav x-cloak
     class="fixed left-0 z-30 flex h-svh overflow-y-auto shrink-0 flex-col border-r bg-emerald-700 p-4 transition-all duration-300 md:relative"
     :class="{
         'w-1/5': !sidebarIsMini,
         'hidden': sidebarIsMini,
         '-translate-x-0': !sidebarIsOpen,
         'translate-x-14': sidebarIsOpen
     }"
     aria-label="sidebar navigation">

     {{-- LOGO --}}
     <div class="flex flex-col px-4 text-white">
         <a href="#" class=" font-bold">
             <span class="sr-only">homepage</span>
             Paud Athaya
         </a>
         <small>Administrator System</small>
     </div>


     <hr class="my-2 border-gray-400">

     {{-- SIDEBAR LINKS --}}


     <div class="flex flex-col gap-3 overflow-y-auto scroll-hidden text-white">

         <div>
             <h1 class="text-white opacity-40 font-semibold text-sm">Main menu</h1>
         </div>

         <a href="{{ route('admin.dashboard') }}" :class=""
             class="{{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 15 15">
                 <path fill="currentColor"
                     d="M5.25 8c.228 0 .426 0 .6.042a1.5 1.5 0 0 1 1.11 1.107c.04.175.04.373.04.601v2.5c0 .228 0 .426-.041.6a1.5 1.5 0 0 1-1.109 1.11c-.174.04-.372.04-.6.04h-2.5c-.228 0-.426 0-.6-.041a1.5 1.5 0 0 1-1.108-1.108C1 12.676 1 12.478 1 12.25v-2.5c0-.228 0-.426.042-.6a1.5 1.5 0 0 1 1.107-1.108C2.324 8 2.522 8 2.75 8zm7 0c.228 0 .426 0 .6.042a1.5 1.5 0 0 1 1.109 1.107c.042.175.041.373.041.601v2.5c0 .228 0 .426-.041.6a1.5 1.5 0 0 1-1.108 1.109c-.175.042-.373.041-.601.041h-2.5c-.228 0-.426 0-.6-.041a1.5 1.5 0 0 1-1.108-1.108C8 12.676 8 12.478 8 12.25v-2.5c0-.228 0-.426.042-.6a1.5 1.5 0 0 1 1.107-1.108C9.324 8 9.522 8 9.75 8zM2.8 9c-.307 0-.373.003-.416.014a.5.5 0 0 0-.37.37c-.01.043-.014.11-.014.416v2.4c0 .308.003.374.014.417a.5.5 0 0 0 .37.37c.043.01.11.013.416.013h2.4c.308 0 .374-.003.417-.014a.5.5 0 0 0 .37-.369c.01-.043.013-.11.013-.417V9.8c0-.307-.003-.373-.014-.416a.5.5 0 0 0-.369-.37C5.574 9.004 5.507 9 5.2 9zm7 0c-.307 0-.373.003-.416.014a.5.5 0 0 0-.37.37c-.01.043-.014.11-.014.416v2.4c0 .308.003.374.014.417a.5.5 0 0 0 .37.37c.043.01.11.013.416.013h2.4c.308 0 .374-.003.417-.014a.5.5 0 0 0 .37-.369c.01-.043.013-.11.013-.417V9.8c0-.307-.004-.373-.014-.416a.5.5 0 0 0-.369-.37c-.043-.01-.11-.014-.417-.014zM5.25 1c.228 0 .426 0 .6.042a1.5 1.5 0 0 1 1.11 1.107c.04.175.04.373.04.601v2.5c0 .228 0 .426-.041.6A1.5 1.5 0 0 1 5.85 6.96c-.174.04-.372.04-.6.04h-2.5c-.228 0-.426 0-.6-.041A1.5 1.5 0 0 1 1.041 5.85C1 5.676 1 5.478 1 5.25v-2.5c0-.228 0-.426.042-.6a1.5 1.5 0 0 1 1.107-1.108C2.324 1 2.522 1 2.75 1zm7 0c.228 0 .426 0 .6.042a1.5 1.5 0 0 1 1.109 1.107c.042.175.041.373.041.601v2.5c0 .228 0 .426-.041.6a1.5 1.5 0 0 1-1.109 1.11c-.174.04-.372.04-.6.04h-2.5c-.228 0-.426 0-.6-.041A1.5 1.5 0 0 1 8.041 5.85C8 5.676 8 5.478 8 5.25v-2.5c0-.228 0-.426.042-.6a1.5 1.5 0 0 1 1.107-1.108C9.324 1 9.522 1 9.75 1zM2.8 2c-.307 0-.373.003-.416.014a.5.5 0 0 0-.37.37c-.01.043-.014.11-.014.416v2.4c0 .308.003.374.014.417a.5.5 0 0 0 .37.37c.043.01.11.013.416.013h2.4c.308 0 .374-.003.417-.014a.5.5 0 0 0 .37-.369c.01-.043.013-.11.013-.417V2.8c0-.307-.003-.373-.014-.416a.5.5 0 0 0-.369-.37C5.574 2.004 5.507 2 5.2 2zm7 0c-.307 0-.373.003-.416.014a.5.5 0 0 0-.37.37c-.01.043-.014.11-.014.416v2.4c0 .308.003.374.014.417a.5.5 0 0 0 .37.37c.043.01.11.013.416.013h2.4c.308 0 .374-.003.417-.014a.5.5 0 0 0 .37-.369c.01-.043.013-.11.013-.417V2.8c0-.307-.004-.373-.014-.416a.5.5 0 0 0-.369-.37c-.043-.01-.11-.014-.417-.014z" />
             </svg>
             <span>Dashboard</span>
         </a>

         <a href="{{ route('admin.bill.index') }}"
             class="{{ request()->routeIs('admin.bill.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <g fill="none" stroke="currentColor" stroke-width="1.5">
                     <path
                         d="M16.755 2h-9.51c-1.159 0-1.738 0-2.206.163a3.05 3.05 0 0 0-1.881 1.936C3 4.581 3 5.177 3 6.37v14.004c0 .858.985 1.314 1.608.744a.946.946 0 0 1 1.284 0l.483.442a1.657 1.657 0 0 0 2.25 0a1.657 1.657 0 0 1 2.25 0a1.657 1.657 0 0 0 2.25 0a1.657 1.657 0 0 1 2.25 0a1.657 1.657 0 0 0 2.25 0l.483-.442a.946.946 0 0 1 1.284 0c.623.57 1.608.114 1.608-.744V6.37c0-1.193 0-1.79-.158-2.27a3.05 3.05 0 0 0-1.881-1.937C18.493 2 17.914 2 16.755 2Z" />
                     <path stroke-linecap="round" d="M10.5 11H17M7 11h.5M7 7.5h.5m-.5 7h.5m3-7H17m-6.5 7H17" />
                 </g>
             </svg>
             <span>Tagihan</span>
         </a>

         <a href="{{ route('admin.category.index') }}"
             class="{{ request()->routeIs('admin.category.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <path fill="currentColor"
                     d="M21 8H7a1 1 0 0 1 0-2h14a1 1 0 0 1 0 2m0 5H7a1 1 0 0 1 0-2h14a1 1 0 0 1 0 2m0 5H7a1 1 0 0 1 0-2h14a1 1 0 0 1 0 2M3 8a1 1 0 0 1-.38-.08a1.2 1.2 0 0 1-.33-.21a1.2 1.2 0 0 1-.21-.33a.95.95 0 0 1 0-.76a1.2 1.2 0 0 1 .21-.33a1 1 0 0 1 1.09-.21a1 1 0 0 1 .33.21a1.2 1.2 0 0 1 .21.33a.94.94 0 0 1 0 .76a1.2 1.2 0 0 1-.21.33A1 1 0 0 1 3 8m0 5a1 1 0 0 1-.38-.08a1.2 1.2 0 0 1-.33-.21a1.2 1.2 0 0 1-.21-.33a.95.95 0 0 1 0-.76a1 1 0 0 1 .21-.33a1.2 1.2 0 0 1 .33-.21a1 1 0 0 1 1.09.21a1 1 0 0 1 .21.33a.94.94 0 0 1 0 .76a1.2 1.2 0 0 1-.21.33a1.2 1.2 0 0 1-.33.21A1 1 0 0 1 3 13m0 5a1 1 0 0 1-.38-.08a1.2 1.2 0 0 1-.33-.21a.99.99 0 0 1-.21-1.09a1 1 0 0 1 .21-.33a1 1 0 0 1 .33-.21a1 1 0 0 1 .76 0a1 1 0 0 1 .33.21a1 1 0 0 1 .21.33a.99.99 0 0 1-.21 1.09a1.2 1.2 0 0 1-.33.21A1 1 0 0 1 3 18" />
             </svg>
             <span>Kategori Pembayaran</span>
         </a>

         <a href="{{ route('admin.service.index') }}"
             class="{{ request()->routeIs('admin.service.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                     stroke-width="1.5">
                     <path d="m8.212 15.637l-3.712.53l.53-3.712l9.546-9.546a2.25 2.25 0 0 1 3.182 3.182z" />
                     <path
                         d="M5.25 8.25h-3a1.5 1.5 0 0 0-1.5 1.5v10.5a1.5 1.5 0 0 0 1.5 1.5h19.5a1.5 1.5 0 0 0 1.5-1.5V9.75a1.5 1.5 0 0 0-1.5-1.5h-1.5m0 9.75h-7.5m7.5-3.75h-4.5" />
                 </g>
             </svg>
             <span>Layanan Pembayaran</span>
         </a>

         <a href="{{ route('admin.manual-payment.index') }}"
             class="{{ request()->routeIs('admin.manual-payment.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <path fill="currentColor"
                     d="M20 17h2v-2h-2zm0-10v6h2V7M6 16h5v2H6m0-6h8v2H6M4 2c-1.11 0-2 .89-2 2v16c0 1.11.89 2 2 2h12c1.11 0 2-.89 2-2V8l-6-6M4 4h7v5h5v11H4Z" />
             </svg>
             <span>Pembayaran Masuk</span>
         </a>

         <a href="{{ route('admin.bank.index') }}"
             class="{{ request()->routeIs('admin.bank.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">


             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 512 512">
                 <rect width="416" height="320" x="48" y="96" fill="none" stroke="currentColor"
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="32" rx="56" ry="56" />
                 <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="60"
                     d="M48 192h416M128 300h48v20h-48z" />
             </svg>
             <span>Akun Bank</span>
         </a>

         <a href="{{ route('admin.student.index') }}"
             class="{{ request()->routeIs('admin.student.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                     stroke-width="1.5">
                     <path d="M2.5 6L8 4l5.5 2L11 7.5V9s-.667-.5-3-.5S5 9 5 9V7.5zm0 0v4" />
                     <path
                         d="M11 8.5v.889c0 1.718-1.343 3.111-3 3.111s-3-1.393-3-3.111V8.5m10.318 2.53s.485-.353 2.182-.353s2.182.352 2.182.352m-4.364 0V10L13.5 9l4-1.5l4 1.5l-1.818 1v1.03m-4.364 0v.288a2.182 2.182 0 1 0 4.364 0v-.289M4.385 15.926c-.943.527-3.416 1.602-1.91 2.947C3.211 19.53 4.03 20 5.061 20h5.878c1.03 0 1.85-.47 2.586-1.127c1.506-1.345-.967-2.42-1.91-2.947c-2.212-1.235-5.018-1.235-7.23 0M16 20h3.705c.773 0 1.387-.376 1.939-.902c1.13-1.076-.725-1.936-1.432-2.357A5.34 5.34 0 0 0 16 16.214" />
                 </g>
             </svg>
             <span>Data Siswa</span>
         </a>

         <a href="{{ route('admin.user.index') }}"
             class="{{ request()->routeIs('admin.user.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 15 15">
                 <path fill="currentColor"
                     d="M10.5 14.49v.5h.5v-.5zm-10 0H0v.5h.5zm14 .01v.5h.5v-.5zM8 3.498a2.5 2.5 0 0 1-2.5 2.498v1C7.433 6.996 9 5.43 9 3.498zM5.5 5.996A2.5 2.5 0 0 1 3 3.498H2a3.5 3.5 0 0 0 3.5 3.498zM3 3.498A2.5 2.5 0 0 1 5.5 1V0A3.5 3.5 0 0 0 2 3.498zM5.5 1A2.5 2.5 0 0 1 8 3.498h1A3.5 3.5 0 0 0 5.5 0zm5 12.99H.5v1h10zm-9.5.5v-1.996H0v1.997zm2.5-4.496h4v-1h-4zm6.5 2.5v1.997h1v-1.997zm-2.5-2.5a2.5 2.5 0 0 1 2.5 2.5h1a3.5 3.5 0 0 0-3.5-3.5zm-6.5 2.5a2.5 2.5 0 0 1 2.5-2.5v-1a3.5 3.5 0 0 0-3.5 3.5zM14 13v1.5h1V13zm.5 1H12v1h2.5zM12 11a2 2 0 0 1 2 2h1a3 3 0 0 0-3-3zm-.5-3A1.5 1.5 0 0 1 10 6.5H9A2.5 2.5 0 0 0 11.5 9zM13 6.5A1.5 1.5 0 0 1 11.5 8v1A2.5 2.5 0 0 0 14 6.5zM11.5 5A1.5 1.5 0 0 1 13 6.5h1A2.5 2.5 0 0 0 11.5 4zm0-1A2.5 2.5 0 0 0 9 6.5h1A1.5 1.5 0 0 1 11.5 5z" />
             </svg>
             <span>Data Orang Tua/User</span>
         </a>

         {{-- POST COLLAPSIBLE --}}
         <div x-data="{ isExpanded: false }" class="flex flex-col">
             <button type="button" x-on:click="isExpanded = ! isExpanded" id="post-btn" aria-controls="post"
                 x-bind:aria-expanded="isExpanded ? 'true' : 'false'"
                 class="flex items-center justify-between rounded gap-2 px-2 py-1.5 text-sm font-medium underline-offset-2 focus:outline-hidden focus-visible:underline"
                 x-bind:class="isExpanded ?
                     ' bg-white text-black' :
                     'text-white'">
                 <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                     <path fill="currentColor"
                         d="M17 19.22H5V7h7V5H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-7h-2z" />
                     <path fill="currentColor"
                         d="M19 2h-2v3h-3c.01.01 0 2 0 2h3v2.99c.01.01 2 0 2 0V7h3V5h-3zM7 9h8v2H7zm0 3v2h8v-2h-3zm0 3h8v2H7z" />
                 </svg>
                 <span class="mr-auto text-left">Posting</span>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                     class="size-5 transition-transform rotate-0 shrink-0"
                     x-bind:class="isExpanded ? 'rotate-180' : 'rotate-0'" aria-hidden="true">
                     <path fill-rule="evenodd"
                         d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z"
                         clip-rule="evenodd" />
                 </svg>

             </button>

             <ul x-cloak x-collapse x-show="isExpanded" aria-labelledby="post-btn" id="post">
                 <li class="px-1 py-0.5 first:mt-2">
                     <a href="{{ route('admin.post.index') }}"
                         class="flex items-center rounded gap-2 px-2 py-1.5 text-sm  underline-offset-2
                         {{ request()->routeIs('admin.post.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }}
                         ">
                         <span>Isi Content</span>

                     </a>
                 </li>
                 <li class="px-1 py-0.5 first:mt-2">
                     <a href="{{ route('admin.post-category.index') }}"
                         class="flex items-center rounded gap-2 px-2 py-1.5 text-sm  underline-offset-2  {{ request()->routeIs('admin.post-category.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }}">
                         <span>Kategori</span>

                     </a>
                 </li>
             </ul>
         </div>

         <div>
             <h1 class="text-white opacity-40 font-semibold text-sm">Lainnya</h1>
         </div>

         <a href="{{ route('admin.log.index') }}" :class=""
             class="{{ request()->routeIs('admin.log.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">

             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <g fill="none">
                     <path
                         d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                     <path fill="currentColor"
                         d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm0 2H5v14h14zm-6.963 2.729c.271-.868 1.44-.95 1.85-.184l.052.11L15.677 12H17a1 1 0 0 1 .117 1.993L17 14h-1.993a1.01 1.01 0 0 1-.886-.524l-.052-.11l-.953-2.384l-1.654 5.293c-.259.828-1.355.953-1.807.255l-.06-.105L8.381 14H7a1 1 0 0 1-.117-1.993L7 12h1.994c.34 0 .654.17.84.449l.063.11l.388.776z" />
                 </g>
             </svg>
             <span>Log System</span>
         </a>

     </div>

 </nav>
