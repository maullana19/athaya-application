@extends('layouts.user')

@section('title', 'Home')

@section('content-user')

    <section class="mb-5">
        <x-users.ui.heading userNames="{{ Auth::user()->name }}" />
    </section>

    <div class="flex items-center justify-between text-gray-700 mb-4 px-1 mx-auto max-w-lg">
        <h1 class="font-medium ">Siswa Terdaftar</h1>
    </div>

    {{-- If any student is Registered --}}
    @forelse ($registeredStudents as $student)
        <section class="mb-6">
            <x-users.ui.student-card :nameStudent="$student->name_student" :codeStudent="$student->code_student" :nisnStudent="$student->nisn" :createdDate="$student->created_at"
                :photoStudent="$student->images_src ? asset('storage/' . $student->images_src) : null" detailUrl="{{ route('user.student.show', $student->id) }}" :statusStudent="$student->status_label" />
        </section>

    @empty
        <section
            class="max-w-lg mx-auto flex flex-col gap-2 justify-center items-center bg-white text-gray-500 mb-6 p-6 rounded-lg shadow">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="size-11" viewBox="0 0 256 256">
                    <path fill="currentColor"
                        d="m225.9 58.31l-96-32a6 6 0 0 0-3.8 0l-96 32A6 6 0 0 0 26 64v80a6 6 0 0 0 12 0V72.32l38.68 12.9A62 62 0 0 0 99 174.75c-19.25 6.53-36 19.59-48 38a6 6 0 0 0 10 6.53C76.47 195.59 100.88 182 128 182s51.53 13.59 67 37.28a6 6 0 0 0 10-6.56c-12-18.38-28.73-31.44-48-38a62 62 0 0 0 22.27-89.53l46.63-15.5a6 6 0 0 0 0-11.38M178 120a50 50 0 1 1-89.37-30.8l37.47 12.49a6 6 0 0 0 3.8 0l37.47-12.49A49.78 49.78 0 0 1 178 120m-50-30.32L51 64l77-25.68L205 64Z" />
                </svg>
            </div>
            <p>
                Tidak ada data siswa!
            </p>
            <small class="mb-4 text-center"> silahkan daftarkan Data diri siswa anda terlebih
                dahulu.</small>

            <x-users.ui.user-button href="{{ route('user.student.form') }}">
                Daftarkan Siswa
            </x-users.ui.user-button>
        </section>
    @endforelse

    <div class="flex items-center justify-between text-gray-700 mb-4 px-1 mx-auto max-w-lg">
        <h1 class="font-medium ">List Menu</h1>
        <div x-data="{ isOpen: false, openedWithKeyboard: false, leaveTimeout: null }" x-on:mouseleave.prevent="leaveTimeout = setTimeout(() => { isOpen = false }, 250)"
            x-on:mouseenter="leaveTimeout ? clearTimeout(leaveTimeout) : true"
            x-on:keydown.esc.prevent="isOpen = false, openedWithKeyboard = false"
            x-on:click.outside="isOpen = false, openedWithKeyboard = false" class="relative w-fit">
            <!-- Toggle Button -->
            <button type="button" x-on:mouseover="isOpen = true" x-on:keydown.space.prevent="openedWithKeyboard = true"
                x-on:keydown.enter.prevent="openedWithKeyboard = true" x-on:keydown.down.prevent="openedWithKeyboard = true"
                class="inline-flex items-center gap-2 whitespace-nowrap text-sm font-medium tracking-wide transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-outline-strong "
                x-bind:class="isOpen || openedWithKeyboard ? 'text-emerald-500' :
                    'text-gray-700'"
                x-bind:aria-expanded="isOpen || openedWithKeyboard" aria-haspopup="true">

                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24">
                    <path fill="currentColor" fill-rule="evenodd"
                        d="M2.25 6A.75.75 0 0 1 3 5.25h18a.75.75 0 0 1 0 1.5H3A.75.75 0 0 1 2.25 6m0 4A.75.75 0 0 1 3 9.25h18a.75.75 0 0 1 0 1.5H3a.75.75 0 0 1-.75-.75m0 4a.75.75 0 0 1 .75-.75h7a.75.75 0 0 1 0 1.5H3a.75.75 0 0 1-.75-.75m11.18.512a.75.75 0 0 1 1.058-.081l3.012 2.581l3.012-2.581a.75.75 0 1 1 .976 1.138l-3.5 3a.75.75 0 0 1-.976 0l-3.5-3a.75.75 0 0 1-.081-1.057M2.25 18a.75.75 0 0 1 .75-.75h7a.75.75 0 0 1 0 1.5H3a.75.75 0 0 1-.75-.75"
                        clip-rule="evenodd" />
                </svg>
            </button>
            <!-- Dropdown Menu -->
            <div x-cloak x-show="isOpen || openedWithKeyboard" x-transition x-trap="openedWithKeyboard"
                x-on:click.outside="isOpen = false, openedWithKeyboard = false"
                x-on:keydown.down.prevent="$focus.wrap().next()" x-on:keydown.up.prevent="$focus.wrap().previous()"
                class="absolute bg-white top-6 right-2 flex w-fit min-w-52 flex-col overflow-hidden shadow-lg rounded border border-outline py-1.5"
                role="menu">
                <a href="{{ route('user.bill.show-all') }}"
                    class="px-4 py-2 text-sm  focus-visible:outline-hidden focus:ring-emerald-600" role="menuitem">Lihat
                    semua tagihan</a>

                <a href="{{ route('user.payment.show') }}"
                    class="px-4 py-2 text-sm  focus-visible:outline-hidden focus:ring-emerald-600" role="menuitem">Lihat
                    semua Pembayaran</a>

            </div>
        </div>

    </div>

    {{-- Tabs --}}
    <section x-data="{ tab: 'billsTab' }" class="mx-auto max-w-lg mb-6">
        <div class="grid grid-flow-col overflow-x-auto scroll-hidden gap-5">

            <!-- Tab Tagihan -->
            <button @click="tab = 'billsTab'"
                :class="tab === 'billsTab'
                    ?
                    'flex items-center justify-center gap-2 font-bold text-white bg-emerald-600 rounded-lg focus:outline-none' :
                    'flex items-center justify-center gap-2 text-gray-500 bg-gray-200 rounded-lg'"
                class="py-2 px-3 text-start text-xs">
                <!-- Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="size-9" viewBox="0 0 32 32">
                    <path fill="currentColor"
                        d="m16 7.78l-.313.095l-12.5 4.188L.345 13L2 13.53v8.75c-.597.347-1 .98-1 1.72a2 2 0 1 0 4 0c0-.74-.403-1.373-1-1.72v-8.06l2 .655V20c0 .82.5 1.5 1.094 1.97c.594.467 1.332.797 2.218 1.093c1.774.59 4.112.937 6.688.937s4.914-.346 6.688-.938c.886-.295 1.624-.625 2.218-1.093C25.5 21.5 26 20.82 26 20v-5.125l2.813-.938L31.655 13l-2.843-.938l-12.5-4.187zm0 2.095L25.375 13L16 16.125L6.625 13zm-8 5.688l7.688 2.562l.312.094l.313-.095L24 15.562V20c0 .01.004.126-.313.375c-.316.25-.883.565-1.625.813C20.58 21.681 18.395 22 16 22s-4.58-.318-6.063-.813c-.74-.247-1.308-.563-1.624-.812C7.995 20.125 8 20.01 8 20z" />
                </svg>
                Tagihan Siswa
            </button>

            <!-- Tab Pembayaran -->
            <button @click="tab = 'paymentTab'"
                :class="tab === 'paymentTab'
                    ?
                    'flex items-center justify-center gap-2 font-bold text-white bg-emerald-600 rounded-lg' :
                    'flex items-center justify-center gap-2 text-gray-500 bg-gray-200 rounded-lg'"
                class="py-2 px-3 text-start text-xs">
                <!-- Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="size-9" viewBox="0 0 16 16">
                    <path fill="currentColor"
                        d="M10.5 10a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zM1 5.5A2.5 2.5 0 0 1 3.5 3h9A2.5 2.5 0 0 1 15 5.5v5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 10.5zM14 6v-.5A1.5 1.5 0 0 0 12.5 4h-9A1.5 1.5 0 0 0 2 5.5V6zM2 7v3.5A1.5 1.5 0 0 0 3.5 12h9a1.5 1.5 0 0 0 1.5-1.5V7z" />
                </svg>
                Proses Pembayaran
            </button>

            <!-- Tab Lunas -->
            <button @click="tab = 'paidTab'"
                :class="tab === 'paidTab'
                    ?
                    'flex items-center justify-center gap-2 font-bold text-white bg-emerald-600 rounded-lg' :
                    'flex items-center justify-center gap-2 text-gray-500 bg-gray-200 rounded-lg'"
                class="py-2 px-3 text-start text-xs">
                <!-- Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="size-9" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10s10-4.5 10-10S17.5 2 12 2m0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8s8 3.59 8 8s-3.59 8-8 8m4.59-12.42L10 14.17l-2.59-2.58L6 13l4 4l8-8z" />
                </svg>
                Tagihan Lunas
            </button>
        </div>

        {{-- BILL TAB --}}
        <div x-show="tab === 'billsTab'" class="py-4 space-y-3">
            @forelse ($billsUnpaid as $bill)
                <x-users.ui.bill-card :bill="$bill" />
            @empty

                <x-users.ui.empty-state icon="receipt" message="Belum ada tagihan"
                    subtext="Tagihan akan muncul setelah siswa terdaftar dan layanan ditambahkan." />
            @endforelse
        </div>

        {{-- PAYMENT TAB --}}
        <div x-show="tab === 'paymentTab'" class="py-4 space-y-3">

            <div x-data="{ statusFilter: '' }">

                @forelse ($groupedPaymentByDates as $date => $payments)
                    <div class="space-y-2 mb-2">
                        <div class="flex items-center my-3">
                            <div class="flex-grow border-t border-gray-300"></div>
                            <span class="px-4 text-sm font-semibold text-gray-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                            </span>
                        </div>

                        @foreach ($payments as $payment)
                            <div x-show="!statusFilter || '{{ $payment->status }}' === statusFilter" class="mb-3 ">
                                <x-users.ui.collapsible-card :title="$payment->status_label">
                                    <x-users.ui.payment-history-card :payment="$payment" />
                                </x-users.ui.collapsible-card>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <x-users.ui.empty-state icon="receipt" message="Belum ada data pembayaran."
                        subtext="Data pembayaran akan muncul setelah pembayaran tagihan dilakukan." />
                @endforelse
            </div>


        </div>

        {{-- STATUS PAID BILL --}}
        <div x-show="tab === 'paidTab'" class="py-4 space-y-2">
            @forelse ($billsPaid as $bill)
                <x-users.ui.collapsible-card :title="$bill->short_bill_id . ' - ' . $bill->status_label">
                    <div class="flex flex-col space-y-3 text-sm text-gray-700">

                        <div class="flex items-start justify-between gap-2">
                            <p class="text-xs">
                                Terima kasih <span class="font-semibold">{{ Auth::user()->name }}</span>, pembayaran
                                tagihan
                                ini telah Lunas.
                            </p>
                            <x-users.ui.status-badge-bill :status="$bill->status" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">Tanggal Pembayaran</p>
                                <p class="font-medium">{{ $bill->created_at->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Total Pembayaran</p>
                                <p class="font-semibold text-green-600">Rp {{ number_format($bill->amount, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="border-t pt-3 flex items-center gap-2 justify-between">
                            <small>Data ini akan otomatis hilang dalam 30 hari.</small>
                            <a href="{{ route('user.payment.invoicePaidBill', $bill->id) }}"
                                class="inline-flex items-center gap-1 px-2 py-2 bg-blue-600 text-white text-nowrap text-xs rounded-lg hover:bg-blue-700 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-3" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Download Invoice
                            </a>
                        </div>

                    </div>
                </x-users.ui.collapsible-card>

            @empty
                <x-users.ui.empty-state icon="noinfo" message="Belum ada pembayaran lunas"
                    subtext="Informasi mengenai tagihan yang sudah lunas akan tampil disini." />
            @endforelse

        </div>
    </section>

    {{-- Information Section --}}
    <div class="flex items-center justify-between mb-4 px-1 mx-auto max-w-lg text-gray-700">
        <h1 class="font-medium">Informasi Lain</h1>
        <span>
            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 48 48">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="3">
                    <path
                        d="M42.5 19h-3m-31 0h3m14-17v3M13.479 6.98l2.12 2.122M37.52 6.98l-2.122 2.122m-8.587 3.325c-8.819 7.698-18.314 17.38-21.687 20.87c-.79.817-1.042 2.008-.587 3.048c.248.565.541 1.182.844 1.707s.691 1.087 1.057 1.584c.672.915 1.83 1.291 2.932 1.016c4.709-1.177 17.842-4.558 28.918-8.346" />
                    <path
                        d="M21.612 17.193s2.091 2.092 5.636 8.232s4.311 8.997 4.311 8.997m-8.863 2.935l.594 2.218a4.59 4.59 0 1 1-8.87 2.376l-.494-1.848M26.046 11.1s2.397 2.621 7.166 10.882s5.841 11.647 5.841 11.647" />
                </g>
            </svg>
        </span>
    </div>

    <section class="w-full mx-auto max-w-lg mb-3 flex items-center overflow-x-auto scroll-hidden gap-4 py-2">

        @forelse ($contentPost as $itemPost)
            <x-users.ui.article-card :titleArticle="$itemPost->title" :subArticle="$itemPost->content" :imgArticle="$itemPost->thumbnail ? asset('storage/' . $itemPost->thumbnail) : null"
                urlArticle="{{ route('user.content.show', $itemPost->id) }}" />
        @empty
            <x-users.ui.empty-state icon="noinfo" message="Belum ada informasi apapun"
                subtext="Informasi mengenai pengumuman dan informasi lainnya akan tampil disini." />
        @endforelse

    </section>

@endsection


{{-- KODE MAINTENANCE = MaintenanceModeByLanz19 --}}

{{-- https://paudathaya.com//MaintenanceModeByLanz19 --}}
