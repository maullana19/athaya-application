@extends('layouts.user')

@section('title', 'Tentang')

@section('content-user')
    <div class="min-h-screen p-5">
        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold">Tentang</h1>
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

        {{-- Informasi --}}
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Informasi</h2>
            <p class="text-gray-600 text-sm">Email: <span class="font-medium">affrinasm@paudathaya.com</span></p>
            <p class="text-gray-600 text-sm">WhatsApp: <span class="font-medium">0838-0605-4024</span></p>
            <p class="text-gray-600 text-sm">Cara Penggunaan : <a href="#" class="font-semibold underline">Guide
                    Book</a></p>
        </div>
    </div>
@endsection
