@extends('layouts.user')

@section('title', 'Home')

@section('content-user')

    <div class="px-2 py-4">

        @php
            $registeredStudents = Auth::user()->students ?? collect();
            $studentsWithBills = $bills->pluck('student_id')->unique();
            $studentsWaitingForBills = $registeredStudents->whereNotIn('id', $studentsWithBills);
        @endphp

        {{-- Header Welcome --}}
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-500 text-white rounded-xl p-4 mb-6">
            <p class="">Selamat Datang Bapak/Ibu, </p>
            <h1 class="font-semibold text-xl">{{ Auth::user()->name }}</h1>
            <small class="text-teal-100">Kelola pembayaran siswa Paud Athaya kini lebih mudah.</small>
        </div>

        {{-- Status Ringkas --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <div class="space-y-3">
                {{-- Card Student --}}
                <x-users.ui.collapsible-card title="Daftar Siswa {{ $registeredStudents->count() }}" open="true">

                    <div class="space-y-4">
                        @if ($registeredStudents->count() > 0)

                            @forelse ($registeredStudents as $student)
                                <x-users.ui.student-card :name="$student->name_student" :nisn="$student->nisn" :photo="$student->images_src ? asset('storage/' . $student->images_src) : null"
                                    detailUrl="{{ route('user.student.show', $student->id) }}" />
                            @empty
                                Tidak ada data siswa tersedia.
                            @endforelse
                        @else
                            Tidak ada data siswa.
                        @endif
                    </div>

                </x-users.ui.collapsible-card>

                {{-- Card Bills --}}
                <x-users.ui.collapsible-card title="Tagihan {{ $bills->count() }}" open="true">
                    @if ($bills->count() > 0)
                        <div class="max-h-96 overflow-y-auto pr-4 space-y-2">
                            <p>Tagihan tersedia : </p>
                            @foreach ($bills as $anyBill)
                                <x-users.ui.payment-card :title="$anyBill->service->name_service" :subtitle="$anyBill->student->name_student" :status="$anyBill->status"
                                    period="{{ \Carbon\Carbon::parse($anyBill->end_date)->format('d-m-Y') }}"
                                    :amount="$anyBill->amount" payUrl="{{ route('payment.manual.form', $anyBill->id) }}" />
                            @endforeach
                        </div>
                    @else
                        <p>Belum ada tagihan.</p>
                    @endif

                </x-users.ui.collapsible-card>

                {{-- Card Payments --}}
                <x-users.ui.collapsible-card title="Pembayaran" open="true">
                    <div class="max-h-96 overflow-y-auto pr-4 space-y-2">
                        <div class="space-y-3">

                            {{-- Installments --}}
                            @if ($anyInstallments->isNotEmpty())
                                <p class="mb-2 text-sm text-gray-700 font-semibold">
                                    Cicilan : <strong>{{ $anyInstallments->count() }}</strong>
                                </p>

                                <div class="space-y-2">
                                    @foreach ($anyInstallments as $bill)
                                        <div class="p-4 border rounded-2xl bg-white shadow-md space-y-3">
                                            <!-- Header -->
                                            <div class="flex justify-between items-center">
                                                <h3 class="text-lg font-semibold text-gray-800">
                                                    {{ $bill->service->name_service }}
                                                </h3>
                                                <span
                                                    class="px-3 py-1 text-xs font-medium rounded-full
                                                        {{ $bill->status === 'installment' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                        {{ $bill->status === 'unpaid' ? 'bg-red-100 text-red-700' : '' }}
                                                        {{ $bill->status === 'paid' ? 'bg-green-100 text-green-700' : '' }}">
                                                    @if ($bill->status === 'installment')
                                                        Menyicil
                                                    @elseif($bill->status === 'unpaid')
                                                        Belum Lunas
                                                    @elseif($bill->status === 'paid')
                                                        Lunas
                                                    @endif
                                                </span>
                                            </div>

                                            <!-- Info siswa -->
                                            <div class="text-sm text-gray-600">
                                                <p><strong>Siswa:</strong> {{ $bill->student->name_student }}</p>
                                                <p><strong>Periode hingga:</strong>
                                                    {{ \Carbon\Carbon::parse($bill->end_date)->format('d-m-Y') }}</p>
                                            </div>

                                            <!-- Nominal -->
                                            <div class="grid grid-cols-3 gap-3 text-sm">
                                                <div class="p-2 bg-gray-100 rounded-lg text-center">
                                                    <p class="text-gray-500">Jumlah</p>
                                                    <p class="font-bold text-gray-800">Rp
                                                        {{ number_format($bill->amount, 0, ',', '.') }}</p>
                                                </div>
                                                <div class="p-2 bg-green-50 rounded-lg text-center">
                                                    <p class="text-gray-500">Telah Dibayar</p>
                                                    <p class="font-bold text-green-600">Rp
                                                        {{ number_format($bill->paid_amount, 0, ',', '.') }}</p>
                                                </div>
                                                <div class="p-2 bg-red-50 rounded-lg text-center">
                                                    <p class="text-gray-500">Sisa</p>
                                                    <p class="font-bold text-red-600">Rp
                                                        {{ number_format($bill->remaining_amount, 0, ',', '.') }}</p>
                                                </div>
                                            </div>

                                            <!-- Footer -->
                                            <p class="text-xs text-gray-500 italic">
                                                *Silakan lanjutkan pembayaran di menu Tagihan.
                                            </p>
                                        </div>
                                    @endforeach

                                </div>
                            @else
                                <p class="text-gray-500">Tidak ada cicilan aktif 🎉</p>
                            @endif
                        </div>
                    </div>
                </x-users.ui.collapsible-card>

                {{-- Card History --}}
                <x-users.ui.collapsible-card title="Riwayat" open="true">
                    <div class="max-h-96 overflow-y-auto pr-4 space-y-2">
                        @forelse ($manualPayments as $historyPayment)
                            <x-users.ui.history-transaction :amount="$historyPayment->amount" :transferDate="$historyPayment->transfer_date" :studentName="$historyPayment->bill->student->name_student"
                                :proof="$historyPayment->proof ? asset('storage/' . $historyPayment->proof) : null" :status="$historyPayment->status" :billName="$historyPayment->bill->service->name_service" />
                        @empty
                            <p class="text-gray-500 text-sm">Belum ada riwayat pembayaran.</p>
                        @endforelse
                    </div>

                </x-users.ui.collapsible-card>
            </div>

        </div>

        @if ($registeredStudents->count() == 0)
            <div class="bg-sky-100 border-2 border-blue-200 rounded-lg p-6 text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-blue-800 mb-2">Tahap Pertama</h3>
                <p class="text-blue-600 mb-4">Daftarkan data siswa Anda terlebih dahulu untuk melanjutkan ke proses
                    beberapa tagihan.</p>
                <x-users.ui.user-button href="{{ route('user.student.form') }}">
                    📝 Daftar Siswa Sekarang
                </x-users.ui.user-button>
            </div>
        @endif

    </div>

@endsection
