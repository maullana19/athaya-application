@extends('layouts.admin')

@section('title', 'Admin | Dashboard')

@section('content')

    <div class="space-y-4">
        {{-- Statistik Cards --}}
        <div class="grid grid-cols-3 gap-4">
            <x-admin.ui.stat-card title="Total Tagihan" :value="number_format($billsTotal, 0, ',', '.')" color="emerald">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M9.5 10.5H12a1 1 0 0 0 0-2h-1V8a1 1 0 0 0-2 0v.55a2.5 2.5 0 0 0 .5 4.95h1a.5.5 0 0 1 0 1H8a1 1 0 0 0 0 2h1v.5a1 1 0 0 0 2 0v-.55a2.5 2.5 0 0 0-.5-4.95h-1a.5.5 0 0 1 0-1M21 12h-3V3a1 1 0 0 0-.5-.87a1 1 0 0 0-1 0l-3 1.72l-3-1.72a1 1 0 0 0-1 0l-3 1.72l-3-1.72a1 1 0 0 0-1 0A1 1 0 0 0 2 3v16a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-6a1 1 0 0 0-1-1M5 20a1 1 0 0 1-1-1V4.73l2 1.14a1.08 1.08 0 0 0 1 0l3-1.72l3 1.72a1.08 1.08 0 0 0 1 0l2-1.14V19a3 3 0 0 0 .18 1Zm15-1a1 1 0 0 1-2 0v-5h2Z" />
                    </svg>
                </x-slot>

            </x-admin.ui.stat-card>

            <x-admin.ui.stat-card title="Total Pembayaran" :value="number_format($verifiedPaymentAmount, 0, ',', '.')" color="blue">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M7 4C4.8 4 3 5.8 3 8s1.8 4 4 4s4-1.8 4-4s-1.8-4-4-4m0 6c-1.1 0-2-.9-2-2s.9-2 2-2s2 .9 2 2s-.9 2-2 2m0 4c-3.9 0-7 1.8-7 4v2h11v-2H2c0-.6 1.8-2 5-2c1.8 0 3.2.5 4 1v-2.2c-1.1-.5-2.5-.8-4-.8M22 4h-7c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2m-6 14h-1V6h1zm6 0h-4V6h4z" />
                    </svg>
                </x-slot>
            </x-admin.ui.stat-card>

            <x-admin.ui.stat-card title="Tagihan Aktif" :value="$billsActive" color="red">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 16 16">
                        <path fill="currentColor"
                            d="M16 7a7 7 0 0 1-7 7v-1a6 6 0 1 0-5.918-7H2.07A7.002 7.002 0 0 1 16 7m-8-.236c.371.332.66.756.829 1.236h2.67a.5.5 0 1 0 0-1H9V3.5a.5.5 0 1 0-1 0zM0 9a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5.5 0h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1m0 2h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1m0 2h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1" />
                    </svg>
                </x-slot>
            </x-admin.ui.stat-card>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <x-admin.ui.stat-card title="Total Siswa" :value="$studentTotal" color="default">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.5">
                            <path d="M2.5 6L8 4l5.5 2L11 7.5V9s-.667-.5-3-.5S5 9 5 9V7.5zm0 0v4" />
                            <path
                                d="M11 8.5v.889c0 1.718-1.343 3.111-3 3.111s-3-1.393-3-3.111V8.5m10.318 2.53s.485-.353 2.182-.353s2.182.352 2.182.352m-4.364 0V10L13.5 9l4-1.5l4 1.5l-1.818 1v1.03m-4.364 0v.288a2.182 2.182 0 1 0 4.364 0v-.289M4.385 15.926c-.943.527-3.416 1.602-1.91 2.947C3.211 19.53 4.03 20 5.061 20h5.878c1.03 0 1.85-.47 2.586-1.127c1.506-1.345-.967-2.42-1.91-2.947c-2.212-1.235-5.018-1.235-7.23 0M16 20h3.705c.773 0 1.387-.376 1.939-.902c1.13-1.076-.725-1.936-1.432-2.357A5.34 5.34 0 0 0 16 16.214" />
                        </g>
                    </svg>
                </x-slot>
            </x-admin.ui.stat-card>

            <x-admin.ui.stat-card title="Total User" :value="$userTotal" color="default">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 16 16">
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M5.482 4.344a2 2 0 1 0-2.963 0q-.12.063-.23.136c-.457.305-.75.704-.933 1.073A3.5 3.5 0 0 0 1 6.978V9a1 1 0 0 0 1 1h2.5a3.7 3.7 0 0 1 .684-.962L5.171 9H2V7s0-2 2-2c1.007 0 1.507.507 1.755 1.01c.225-.254.493-.47.793-.636a2.7 2.7 0 0 0-1.066-1.03M4 4a1 1 0 1 0 0-2a1 1 0 0 0 0 2m10 6h-2.5a3.7 3.7 0 0 0-.684-.962L10.829 9H14V7s0-2-2-2c-1.007 0-1.507.507-1.755 1.01a3 3 0 0 0-.793-.636a2.7 2.7 0 0 1 1.066-1.03a2 2 0 1 1 2.963 0q.12.063.23.136c.457.305.75.704.933 1.073A3.45 3.45 0 0 1 15 6.944V9a1 1 0 0 1-1 1m-2-6a1 1 0 1 0 0-2a1 1 0 0 0 0 2" />
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M10 8c0 .517-.196.989-.518 1.344a2.76 2.76 0 0 1 1.163 1.21A3.45 3.45 0 0 1 11 11.977V14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-2.022a2 2 0 0 1 .006-.135a3.5 3.5 0 0 1 .35-1.29a2.76 2.76 0 0 1 1.162-1.21A2 2 0 1 1 10 8m-4 4v2h4v-2s0-2-2-2s-2 2-2 2m3-4a1 1 0 1 1-2 0a1 1 0 0 1 2 0" />
                    </svg>
                </x-slot>
            </x-admin.ui.stat-card>

            <x-admin.ui.stat-card title="Total Akun Bank" :value="$bankTotal" color="default">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"
                            d="M22 12c0-3.771 0-5.657-1.172-6.828S17.771 4 14 4h-4C6.229 4 4.343 4 3.172 5.172S2 8.229 2 12s0 5.657 1.172 6.828S6.229 20 10 20h4c3.771 0 5.657 0 6.828-1.172c.654-.653.943-1.528 1.07-2.828M10 16H6m8 0h-1.5M2 10h5m15 0H11" />
                    </svg>
                </x-slot>
            </x-admin.ui.stat-card>
        </div>


        <div class="grid grid-cols-1 max-h-screen overflow-y-auto space-y-2 pr-3 bg-white p-6 rounded-lg">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h1 class="font-semibold">List notifikasi</h1>
                </div>

                <div>
                    <form action="{{ route('admin.notif.destroyAll') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <x-admin.ui.buttons type="submit" variant="danger">
                            Hapus semua
                        </x-admin.ui.buttons>
                    </form>
                </div>
            </div>

            @forelse ($notifications as $notif)
                <x-admin.ui.notification-card :title="$notif->data['title'] ?? 'Notifikasi'" :message="$notif->data['message'] ?? ''" :time="$notif->created_at"
                    variant="{{ $notif->data['variant'] ?? 'info' }}" icon="{{ $notif->data['icon'] ?? 'bell' }}" />
            @empty
                <p>Tidak ada notifikasi!</p>
            @endforelse

        </div>

    </div>


@endsection
