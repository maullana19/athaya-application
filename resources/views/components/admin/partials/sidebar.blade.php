  <aside :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full'"
      class="sidebar fixed left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden bg-white border-r border-gray-500  px-5 dark:border-gray-800 dark:bg-black lg:static lg:translate-x-0">
      <!-- SIDEBAR HEADER -->
      <div :class="sidebarToggle ? 'justify-center' : 'justify-between'"
          class="flex items-center gap-2 pt-5 sidebar-header pb-4 ">
          <a href="{{ route('admin.dashboard.index') }}" class="flex items-center gap-5">
              <span class="logo" :class="sidebarToggle ? 'hidden' : ''">
                  <img class="dark:hidden rounded-full border" src="{{ asset('images/logos/athaya-icon.jpeg') }}"
                      width="40" height="40" alt="Logo" />
                  <img class="hidden dark:block rounded-full border" src="{{ asset('images/logos/athaya-icon.jpeg') }}"
                      width="40" height="40" alt="Logo" />

              </span>
              <span class="font-bold text-xl dark:text-white" :class="sidebarToggle ? 'hidden' : ''">Paud <span
                      class="text-success-500">Athaya <br> <span class="text-gray-500 text-theme-sm font-normal">Admin
                          Panel</span>
                  </span></span>

              <img class="logo-icon rounded-full" width="120" height="120"
                  :class="sidebarToggle ? 'lg:block' : 'hidden'" src="{{ asset('images/logos/athaya-icon.jpeg') }}"
                  alt="Logo-Mini-Bar" />
          </a>
      </div>
      <!-- SIDEBAR HEADER -->

      <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
          <!-- Sidebar Menu -->
          <nav x-data="{ selected: $persist('Dashboard') }">
              <!-- Menu Group -->
              <div>
                  <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
                      <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">
                          MENU
                      </span>

                      <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
                          class="mx-auto fill-current menu-group-icon" width="24" height="24" viewBox="0 0 24 24"
                          fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                              fill="" />
                      </svg>
                  </h3>

                  <ul class="flex flex-col gap-4 mb-6">
                      <!-- Menu Item Dashboard -->
                      <li>
                          <a href="{{ route('admin.dashboard.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.dashboard.index') ? 'menu-item-active' : 'menu-item-inactive' }}">
                              <svg class="{{ request()->routeIs('admin.dashboard.index') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                                  width="24" height="24" viewBox="0 0 24 24" fill="none"
                                  xmlns="http://www.w3.org/2000/svg">
                                  <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z"
                                      fill="" />
                              </svg>

                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Dashboard
                              </span>
                          </a>
                      </li>

                      <!-- Menu Item Bills -->
                      <li>
                          <a href="{{ route('admin.bill.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.bill.index') ? 'menu-item-active' : 'menu-item-inactive' }}">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                  stroke-width="1.5" width="24" height="24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" fill=""
                                      d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v7.5m2.25-6.466a9.016 9.016 0 0 0-3.461-.203c-.536.072-.974.478-1.021 1.017a4.559 4.559 0 0 0-.018.402c0 .464.336.844.775.994l2.95 1.012c.44.15.775.53.775.994 0 .136-.006.27-.018.402-.047.539-.485.945-1.021 1.017a9.077 9.077 0 0 1-3.461-.203M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                              </svg>

                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Tagihan
                              </span>
                          </a>
                      </li>

                      {{-- Menu item Category --}}
                      <li>
                          <a href="{{ route('admin.categories.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.categories.index') ? 'menu-item-active' : 'menu-item-inactive' }}">
                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                              </svg>


                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Kategori
                              </span>
                          </a>
                      </li>

                      {{-- Menu Item Service --}}
                      <li>
                          <a href="{{ route('admin.service.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.service.index') ? 'menu-item-active' : 'menu-item-inactive' }}">


                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                              </svg>


                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Layanan Pembayaran
                              </span>
                          </a>
                      </li>

                      {{-- Menu Item Payment --}}
                      <li>
                          <a href="{{ route('admin.payment.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.payment.index') ? 'menu-item-active' : 'menu-item-inactive' }}">

                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                              </svg>

                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Data Pembayaran
                              </span>
                          </a>
                      </li>

                      {{-- Menu Item Student --}}
                      <li>
                          <a href="{{ route('admin.student.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.student.index') ? 'menu-item-active' : 'menu-item-inactive' }}">


                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                              </svg>

                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Data Siswa
                              </span>
                          </a>
                      </li>

                      {{-- Menu Item User Data --}}
                      <li>
                          <a href="{{ route('admin.user.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.user.index') ? 'menu-item-active' : 'menu-item-inactive' }}">
                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                              </svg>

                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Data Pengguna
                              </span>
                          </a>
                      </li>
                      <!-- Menu Item Bank Account -->
                      <li>
                          <a href="{{ route('admin.bank.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.bank.index') ? 'menu-item-active' : 'menu-item-inactive' }}">


                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                              </svg>


                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Akun Bank
                              </span>
                          </a>
                      </li>
                      <li>
                          <a href="{{ route('admin.content.index') }}"
                              class="menu-item group {{ request()->routeIs('admin.content.index') ? 'menu-item-active' : 'menu-item-inactive' }}"">

                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                              </svg>

                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Data Content
                              </span>
                          </a>
                      </li>

                  </ul>
              </div>

              <!-- Others Group -->
              <div>
                  <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
                      <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">
                          Menu Lainnya
                      </span>

                      <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
                          class="mx-auto fill-current menu-group-icon" width="24" height="24"
                          viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                              fill="" />
                      </svg>
                  </h3>

                  <ul class="flex flex-col gap-4 mb-6">
                      {{-- LOG ACTIVITY --}}
                      <li>
                          <a href="{{ route('admin.log-activity.view') }}"
                              class="menu-item group {{ request()->routeIs('admin.log-activity.view') ? 'menu-item-active' : 'menu-item-inactive' }}">
                              <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill="none"
                                  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                              </svg>


                              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                  Log Aktifitas
                              </span>
                          </a>
                      </li>

                  </ul>
              </div>
          </nav>

      </div>
  </aside>
