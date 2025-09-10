@extends('layouts.user')

@section('title', 'Informasi')

@section('content-user')
    <section class="px-4 py-6 max-w-2xl mx-auto">
        {{-- Navigasi --}}
        <div class="mb-6">
            <x-users.ui.navigation-detail titleCenter="Riwayat Transaksi" backUrl="{{ route('user.home.view') }}">
                {{-- Kosong --}}
            </x-users.ui.navigation-detail>
        </div>


        {{-- Grid konten + sidebar --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Konten Post --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white shadow-md rounded-xl border border-gray-200 overflow-hidden">
                    {{-- Gambar Post --}}
                    <img src="{{ $dataPost->image ?? asset('https://images.unsplash.com/photo-1609743522653-52354461eb27?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') }}"
                        alt="{{ $dataPost->title }}" class="w-full h-60 object-cover rounded-t-xl">

                    <div class="px-6 py-5">
                        <h2 class="text-2xl sm:text-3xl font-semibold text-gray-800 mb-2">
                            {{ $dataPost->title }}
                        </h2>
                        <p class="text-sm text-gray-500 mb-4">
                            Diposting pada: {{ $dataPost->created_at->format('d M Y') }}
                        </p>
                        <div class="prose prose-sm sm:prose base text-gray-700 max-w-none">
                            {!! $dataPost->content !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-5">
                <div class="bg-white shadow-md rounded-xl border border-gray-200 p-5 flex flex-col space-y-3">
                    <h3 class="text-lg font-medium text-gray-800">Bantuan & Tindakan</h3>
                    <a href="#" class="text-emerald-600 font-medium hover:underline flex items-center gap-1">
                        Bantuan?
                    </a>
                    <a href="#"
                        class="inline-block mt-2 px-4 py-2 bg-emerald-600 text-white rounded-lg text-center hover:bg-emerald-700 transition">
                        Hubungi Kami
                    </a>
                </div>

                <h3 class="text-lg font-medium text-gray-800 mb-2">Kategori</h3>
                <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                    {{ $dataPost->category_posting->name ?? 'no data' }}
                </span>
            </aside>
        </div>
    </section>
@endsection
