@extends('layouts.user')

@section('title', 'Tentang')

@section('content-user')
    <div class="min-h-screen p-5">
        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-100">Tentang Kami</h1>
            <p class="text-gray-200 mt-2 text-sm">
                Informasi singkat tentang aplikasi & tujuan dibuatnya.
            </p>
        </div>

        {{-- Card Profil / Aplikasi --}}
        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Aplikasi Pembayaran Sekolah</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Aplikasi ini dibuat untuk memudahkan siswa, orang tua, dan pihak sekolah dalam
                mengelola pembayaran kegiatan seperti SPP, buku, ujian, hingga ekstrakurikuler.
                Semua transaksi lebih aman, cepat, dan transparan.
            </p>
        </div>

        {{-- Visi Misi --}}
        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Visi & Misi</h2>
            <ul class="list-disc list-inside text-gray-600 text-sm space-y-2">
                <li>Memberikan kemudahan pembayaran berbasis digital.</li>
                <li>Meningkatkan transparansi transaksi sekolah.</li>
                <li>Meminimalisir keterlambatan pembayaran.</li>
            </ul>
        </div>

        {{-- Kontak --}}
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Kontak</h2>
            <p class="text-gray-600 text-sm">Email: <span class="font-medium">info@sekolahku.id</span></p>
            <p class="text-gray-600 text-sm">Telp: <span class="font-medium">+62 812-3456-7890</span></p>
        </div>

    </div>
@endsection
