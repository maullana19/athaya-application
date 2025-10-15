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
         <small>Admin Panel</small>
     </div>


     <hr class="my-2 border-gray-400">

     {{-- SIDEBAR LINKS --}}


     <div class="flex flex-col gap-3 overflow-y-auto scroll-hidden text-white">

         <div>
             <h1 class="text-white opacity-40 font-semibold text-sm">Main menu</h1>
         </div>

         <a href="{{ route('admin.dashboard') }}" :class=""
             class="{{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <path fill="currentColor"
                     d="M10 3H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1m10 0h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1M10 13H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1m7 0a4 4 0 1 1-3.995 4.2L13 17l.005-.2A4 4 0 0 1 17 13" />
             </svg>
             <span>Dashboard</span>
         </a>

         <a href="{{ route('admin.bill.index') }}"
             class="{{ request()->routeIs('admin.bill.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 16 16">
                 <path fill="currentColor"
                     d="M9 14a7 7 0 1 0-6.93-8H6a3 3 0 0 1 2 .764V3.5a.5.5 0 0 1 1 0V7h2.5a.5.5 0 1 1 0 1H8.828c.11.313.17.65.17 1zM0 9a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5.5 0h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1m0 2h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1m0 2h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1" />
             </svg>
             <span>Tagihan</span>
         </a>

         <a href="{{ route('admin.category.index') }}"
             class="{{ request()->routeIs('admin.category.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 512 512">
                 <path fill="currentColor"
                     d="M40 48c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24h48c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24zm152 16c-17.7 0-32 14.3-32 32s14.3 32 32 32h288c17.7 0 32-14.3 32-32s-14.3-32-32-32zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32h288c17.7 0 32-14.3 32-32s-14.3-32-32-32zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32h288c17.7 0 32-14.3 32-32s-14.3-32-32-32zM16 232v48c0 13.3 10.7 24 24 24h48c13.3 0 24-10.7 24-24v-48c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24m24 136c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24h48c13.3 0 24-10.7 24-24v-48c0-13.3-10.7-24-24-24z" />
             </svg>
             <span>Kategori Pembayaran</span>
         </a>

         <a href="{{ route('admin.service.index') }}"
             class="{{ request()->routeIs('admin.service.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <path fill="currentColor"
                     d="M24 9.33a1.5 1.5 0 0 0-1.5-1.5h-6.57a.3.3 0 0 0-.18.07l-6.34 6.34a2 2 0 0 1-1 .55a20 20 0 0 1-2.89.54a2 2 0 0 1-2-2.39l.5-2.5a2 2 0 0 1 .55-1l1.18-1.18a.26.26 0 0 0-.18-.43H1.5A1.5 1.5 0 0 0 0 9.33v11a1.5 1.5 0 0 0 1.5 1.5h21a1.5 1.5 0 0 0 1.5-1.5Zm-11.5 7.75h8a.75.75 0 0 1 0 1.5h-8a.75.75 0 0 1 0-1.5" />
                 <path fill="currentColor"
                     d="M5.65 10.48a.5.5 0 0 0-.14.25L5 13.23a.49.49 0 0 0 .14.45a.48.48 0 0 0 .45.14l2.5-.5a.5.5 0 0 0 .25-.14l7.76-7.75a1.91 1.91 0 0 0-2.7-2.7Z" />
             </svg>
             <span>Layanan Pembayaran</span>
         </a>

         <a href="{{ route('admin.manual-payment.index') }}"
             class="{{ request()->routeIs('admin.manual-payment.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 48 48">
                 <path fill="currentColor" fill-rule="evenodd"
                     d="M26 9a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0zm8 2a2 2 0 1 1-4 0V6a2 2 0 1 1 4 0zm-18 2a2 2 0 0 1-2-2V6a2 2 0 1 1 4 0v5a2 2 0 0 1-2 2m8 33.5c-7.463 0-12.67-.189-15.921-.367c-3.188-.174-5.85-2.49-6.174-5.776c-.217-2.2-.405-5.284-.405-9.357s.188-7.157.405-9.357c.324-3.287 2.986-5.602 6.174-5.776c3.25-.178 8.458-.367 15.921-.367s12.67.189 15.921.367c3.188.174 5.85 2.49 6.174 5.776c.217 2.2.405 5.284.405 9.357s-.188 7.157-.405 9.357c-.324 3.287-2.986 5.602-6.174 5.776c-3.25.178-8.458.367-15.921.367m0-26a1.5 1.5 0 0 1 1.5 1.5v1.046q.484.06.945.162c1.083.238 2.177.662 2.995 1.32a1.5 1.5 0 1 1-1.88 2.338c-.33-.266-.937-.547-1.757-.727a7.8 7.8 0 0 0-2.491-.134c-.823.096-1.442.33-1.82.617c-.32.245-.492.537-.492 1.003c0 .358.08.556.157.679c.083.132.227.277.494.43c.6.342 1.47.543 2.663.8l.113.023c1.04.223 2.362.505 3.411 1.105c.577.33 1.136.787 1.546 1.438c.415.661.616 1.427.616 2.275c0 1.472-.666 2.62-1.673 3.388c-.823.628-1.832.977-2.827 1.146V40a1.5 1.5 0 0 1-3 0v-1.046q-.484-.06-.945-.163c-1.083-.237-2.177-.66-2.994-1.318a1.5 1.5 0 0 1 1.879-2.339c.33.266.937.547 1.757.727a7.8 7.8 0 0 0 2.491.134c.823-.096 1.442-.329 1.82-.617c.32-.245.492-.537.492-1.003c0-.358-.08-.556-.157-.679c-.083-.132-.227-.277-.493-.43c-.6-.342-1.47-.544-2.664-.8l-.113-.023c-1.04-.223-2.362-.505-3.41-1.105c-.578-.33-1.137-.787-1.546-1.439c-.415-.66-.617-1.427-.617-2.274c0-1.472.666-2.62 1.673-3.388c.823-.628 1.832-.977 2.827-1.146V22a1.5 1.5 0 0 1 1.5-1.5M35 31a2 2 0 0 1 2-2h1a2 2 0 1 1 0 4h-1a2 2 0 0 1-2-2m-24-2a2 2 0 1 1 0 4h-1a2 2 0 1 1 0-4z"
                     clip-rule="evenodd" />
             </svg>
             <span>Data Pembayaran</span>
         </a>

         <a href="{{ route('admin.bank.index') }}"
             class="{{ request()->routeIs('admin.bank.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 32 32">
                 <path fill="currentColor" d="M8 14h11v2H8Zm0 5h13v2H8Z" />
                 <path fill="currentColor"
                     d="M28 4H4a2 2 0 0 0-2 2v20a2 2 0 0 0 2 2h24a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2m0 2v2H4V6ZM4 26V10h24v16Z" />
             </svg>
             <span>Akun Bank</span>
         </a>

         <a href="{{ route('admin.student.index') }}"
             class="{{ request()->routeIs('admin.student.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24">
                 <path fill="currentColor"
                     d="M16 8c0 2.21-1.79 4-4 4s-4-1.79-4-4l.11-.94L5 5.5L12 2l7 3.5v5h-1V6l-2.11 1.06zm-4 6c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4" />
             </svg>
             <span>Data Siswa</span>
         </a>

         <a href="{{ route('admin.user.index') }}"
             class="{{ request()->routeIs('admin.user.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }} flex items-center gap-2 px-2 py-1.5 text-sm font-medium text-on-surface underline-offset-2 hover:bg-gray-200 hover:text-black rounded focus-visible:underline focus:outline-hidden ">
             <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 16 16">
                 <path fill="currentColor"
                     d="M7 14s-1 0-1-1s1-4 5-4s5 3 5 4s-1 1-1 1zm4-6a3 3 0 1 0 0-6a3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5a2.5 2.5 0 0 0 0 5" />
             </svg>
             <span>Data Orang Tua/User</span>
         </a>

         {{-- POST COLLAPSIBLE --}}
         <div x-data="{ isExpanded: false }" class="flex flex-col">
             <button type="button" x-on:click="isExpanded = ! isExpanded" id="post-btn" aria-controls="post"
                 x-bind:aria-expanded="isExpanded ? 'true' : 'false'"
                 class="flex items-center justify-between rounded gap-2 px-2 py-1.5 text-sm font-medium underline-offset-2 focus:outline-hidden focus-visible:underline"
                 x-bind:class="isExpanded ?
                     'text-on-surface-strong bg-white text-black' :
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
                         {{ request()->routeIs('admin.user.index') ? 'bg-gray-100 font-semibold text-gray-700' : '' }}
                         ">
                         <span>Isi Content</span>
                         <span class="ml-auto font-bold">0</span>
                     </a>
                 </li>
                 <li class="px-1 py-0.5 first:mt-2">
                     <a href="{{ route('admin.post-category.index') }}"
                         class="flex items-center rounded-radius gap-2 px-2 py-1.5 text-sm  underline-offset-2 ">
                         <span>Kategori</span>
                         <span class="ml-auto font-bold">0</span>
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
                 <path fill="currentColor"
                     d="M6.962 2.421c1.276-.171 2.908-.171 4.981-.171h.114c2.073 0 3.705 0 4.98.171c1.31.176 2.354.545 3.175 1.367c.822.821 1.19 1.866 1.367 3.174c.171 1.276.171 2.908.171 4.981v.114c0 2.073 0 3.705-.171 4.98c-.176 1.31-.545 2.354-1.367 3.175c-.821.822-1.866 1.19-3.174 1.367c-1.276.171-2.908.171-4.981.171h-.114c-2.073 0-3.705 0-4.98-.171c-1.31-.176-2.354-.545-3.175-1.367c-.822-.821-1.19-1.866-1.367-3.174c-.171-1.276-.171-2.908-.171-4.981v-.114c0-2.073 0-3.705.171-4.98c.176-1.31.545-2.354 1.367-3.175c.821-.822 1.866-1.19 3.174-1.367m4.773 4.432a.75.75 0 0 0-1.431-.132L8.492 11.25H7a.75.75 0 0 0 0 1.5h2a.75.75 0 0 0 .696-.472l1.063-2.657l1.506 7.526a.75.75 0 0 0 1.431.132l1.812-4.529H17a.75.75 0 0 0 0-1.5h-2a.75.75 0 0 0-.696.471L13.24 14.38z" />
             </svg>
             <span>Log System</span>
         </a>

     </div>

 </nav>
