@extends('layouts.user')

@section('title', 'Home')

@section('content-user')

    <div class="px-2 py-4 max-w-lg mx-auto">
        {{-- Header Content --}}
        <x-users.ui.heading titleHeading="Selamat Datang Bapak atau Ibu," nameUserHeading="{{ Auth::user()->name }}"
            subHeading="Kelola pembayaran siswa kini lebih mudah." :urlDetailUser="route('user.profile.show')" />


        <div class="mb-4 px-2">
            <h1 class="font-bold text-gray-100 text-xl mb-4">List Menu</h1>
        </div>
        <div class="mb-6">
            <x-users.ui.menu-card />
        </div>

        {{-- Status Student, Bills, Payments, History, Content --}}
        <div class="grid grid-cols-1 gap-4 mb-6">

            <div class="space-y-3">
                {{-- Card Student --}}
                <x-users.ui.collapsible-card title="Daftar Siswa {{ $registeredStudents->count() }}" open="true">

                    <div class="space-y-4 scroll-mt-48" id="students">

                        @forelse ($registeredStudents as $student)
                            <x-users.ui.student-card :name="$student->name_student" :nisn="$student->nisn" :photo="$student->images_src ? asset('storage/' . $student->images_src) : null"
                                detailUrl="{{ route('user.student.show', $student->id) }}" />
                        @empty
                            <div class=" flex flex-col gap-1 justify-center items-center text-gray-500">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44"
                                        viewBox="0 0 256 256">
                                        <path fill="currentColor"
                                            d="m225.9 58.31l-96-32a6 6 0 0 0-3.8 0l-96 32A6 6 0 0 0 26 64v80a6 6 0 0 0 12 0V72.32l38.68 12.9A62 62 0 0 0 99 174.75c-19.25 6.53-36 19.59-48 38a6 6 0 0 0 10 6.53C76.47 195.59 100.88 182 128 182s51.53 13.59 67 37.28a6 6 0 0 0 10-6.56c-12-18.38-28.73-31.44-48-38a62 62 0 0 0 22.27-89.53l46.63-15.5a6 6 0 0 0 0-11.38M178 120a50 50 0 1 1-89.37-30.8l37.47 12.49a6 6 0 0 0 3.8 0l37.47-12.49A49.78 49.78 0 0 1 178 120m-50-30.32L51 64l77-25.68L205 64Z" />
                                    </svg>
                                </div>
                                <p>
                                    Tidak ada data siswa tersedia.
                                </p>
                                <small> silahkan daftarkan data diri siswa anda terlebih
                                    dahulu.</small>
                            </div>

                            <x-users.ui.user-button class="w-full" href="{{ route('user.student.form') }}">
                                Daftarkan Siswa
                            </x-users.ui.user-button>
                        @endforelse

                    </div>

                </x-users.ui.collapsible-card>

                {{-- Card Bills --}}
                <x-users.ui.collapsible-card title="Tagihan Siswa" open="true">
                    @if ($bills->count() > 0)
                        <div class="max-h-96 overflow-y-auto pr-4 space-y-4 scroll-mt-48" id="billings">
                            <div class="flex justify-between items-center py-3">
                                <p class="text-gray-600">List tagihan</p>
                                <p class="text-emerald-600"><span
                                        class="bg-sky-600 text-white rounded-full px-2 py-1">{{ $bills->count() }}</span>
                                </p>
                            </div>

                            @foreach ($bills as $anyBill)
                                <x-users.ui.bill-card :title="$anyBill->service->name_service" :subtitle="$anyBill->student->name_student" :status="$anyBill->status"
                                    period="{{ \Carbon\Carbon::parse($anyBill->end_date)->format('d-m-Y') }}"
                                    :amount="$anyBill->amount" payUrl="{{ route('user.payment.form', $anyBill->id) }}" />
                            @endforeach
                        </div>
                    @else
                        <div class=" flex flex-col gap-1 justify-center items-center text-gray-500 scroll-mt-48"
                            id="billings">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 16 16">
                                    <path fill="currentColor"
                                        d="M16 7a7 7 0 0 1-7 7v-1a6 6 0 1 0-5.918-7H2.07A7.002 7.002 0 0 1 16 7m-8-.236c.371.332.66.756.829 1.236h2.67a.5.5 0 1 0 0-1H9V3.5a.5.5 0 1 0-1 0zM0 9a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5.5 0h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1m0 2h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1m0 2h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1" />
                                </svg>
                            </div>
                            <p>
                                Belum ada tagihan.
                            </p>
                            <small> Informasi tagihan akan tampil disini.</small>
                        </div>


                    @endif

                </x-users.ui.collapsible-card>

                {{-- Card Payments --}}
                <x-users.ui.collapsible-card title="Pembayaran" open="true">
                    <div class="max-h-96 overflow-y-auto pr-4 space-y-2 scroll-mt-48" id="payments">
                        <div class="space-y-1">
                            {{-- Installments --}}
                            @if ($anyInstallments->isNotEmpty())

                                <div class="flex justify-between items-center py-3">
                                    <p class="text-gray-600">List Pembayaran Cicilan</p>
                                    <p class="text-emerald-600"><span
                                            class="bg-sky-600 text-white rounded-full px-2 py-1">{{ $anyInstallments->count() }}</span>
                                    </p>
                                </div>

                                <div class="space-y-2 py-2">
                                    @foreach ($anyInstallments as $bill)
                                        <x-users.ui.installment-card :name-service="$bill->service->name_service" :status="$bill->status" :student-name="$bill->student->name_student"
                                            :end-date="$bill->end_date" :amount="$bill->amount" :paid-amount="$bill->paid_amount" :remaining-amount="$bill->remaining_amount" />
                                    @endforeach

                                </div>
                            @else
                                <div class=" flex flex-col gap-1 justify-center items-center text-gray-500">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44"
                                            viewBox="0 0 48 48">
                                            <path fill="currentColor"
                                                d="M4 15.25A6.25 6.25 0 0 1 10.25 9h27.5A6.25 6.25 0 0 1 44 15.25v17.5A6.25 6.25 0 0 1 37.75 39h-27.5A6.25 6.25 0 0 1 4 32.75zm6.25-3.75a3.75 3.75 0 0 0-3.75 3.75v3.25h35v-3.25a3.75 3.75 0 0 0-3.75-3.75zM6.5 32.75a3.75 3.75 0 0 0 3.75 3.75h27.5a3.75 3.75 0 0 0 3.75-3.75V21h-35zm24.75-3.25a1.25 1.25 0 1 0 0 2.5h5.5a1.25 1.25 0 1 0 0-2.5z" />
                                        </svg>
                                    </div>
                                    <p>
                                        Belum ada pembayaran atau cicilan aktif.
                                    </p>
                                    <small>Informasi mengenai pembayaran menyicil akan tampil disini.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </x-users.ui.collapsible-card>

                {{-- Card History --}}
                <x-users.ui.collapsible-card title="Riwayat Transaksi" open="true">
                    <div class="max-h-96 overflow-y-auto pr-4 space-y-2 scroll-mt-48" id="history-payment">

                        @forelse ($manualPayments as $historyPayment)
                            <x-users.ui.transaction-histories
                                titleHistory="{{ $historyPayment->bill->service->name_service }}"
                                transferDates="{{ $historyPayment->created_at }}" status="{{ $historyPayment->status }}"
                                detailUrl="{{ route('user.payment.show-history', $historyPayment->id) }}"
                                nominalTransfer="{{ $historyPayment->amount }}" />
                        @empty

                            <div class=" flex flex-col gap-1 justify-center items-center text-gray-500">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44"
                                        viewBox="0 0 24 24">
                                        <g fill="none">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="1.5" d="M12 8v4l2.5 2.5" />
                                            <path fill="currentColor"
                                                d="m5.604 5.604l-.53-.53zM4.338 6.871l-.75.003a.75.75 0 0 0 .746.747zm2.542.762a.75.75 0 1 0 .007-1.5zM5.075 4.321a.75.75 0 1 0-1.5.008zm-1.248 6.464a.75.75 0 1 0-1.486-.204zm15.035-5.647c-3.82-3.82-9.993-3.86-13.788-.064l1.06 1.06c3.2-3.199 8.423-3.18 11.668.064zM5.138 18.862c3.82 3.82 9.993 3.86 13.788.064l-1.06-1.06c-3.2 3.199-8.423 3.18-11.668-.064zm13.788.064c3.795-3.795 3.756-9.968-.064-13.788l-1.06 1.06c3.244 3.245 3.263 8.468.064 11.668zM5.074 5.074L3.807 6.34L4.868 7.4l1.266-1.266zm-.74 2.547l2.546.012l.007-1.5l-2.545-.012zm.754-.754L5.075 4.32l-1.5.008l.013 2.545zM2.34 10.58a9.81 9.81 0 0 0 2.797 8.281l1.06-1.06a8.31 8.31 0 0 1-2.371-7.017z" />
                                        </g>
                                    </svg>
                                </div>
                                <p>
                                    Belum ada riwayat transaksi.
                                </p>
                                <small>Informasi mengenai riwayat pembayaran akan tampil disini.</small>
                            </div>
                        @endforelse
                    </div>
                </x-users.ui.collapsible-card>
            </div>

        </div>

        {{-- Register Button If User not have student --}}
        @if ($registeredStudents->count() == 0)
            <div class="bg-sky-100 border-2 border-blue-200 rounded-lg p-6 text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-blue-800 mb-2">Tahap Pertama</h3>
                <p class="text-blue-600 mb-4">Daftarkan data siswa Anda terlebih dahulu untuk melanjutkan ke proses
                    beberapa tagihan.</p>
                <x-users.ui.user-button class="w-full" href="{{ route('user.student.form') }}">
                    📝 Daftar Siswa Sekarang
                </x-users.ui.user-button>
            </div>
        @endif

        {{-- Activity Content --}}
        <div>
            <h1 class="font-bold text-lg text-gray-700">
                Informasi Lainnya
            </h1>
            <div class="flex gap-3 overflow-x-auto py-3 px-1">
                @forelse ($contentPost as $listPost)
                    <x-users.ui.information-card :titlePost="$listPost->title" :datePost="$listPost->created_at" :contentPost="$listPost->content"
                        :urlPost="route('user.content.show', $listPost->id)" />
                @empty
                    <p>Tidak ada informasi apapun.</p>
                @endforelse
            </div>
        </div>

    </div>

@endsection
