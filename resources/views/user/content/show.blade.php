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
                    <img src="{{ $dataPost->thumbnail ? asset('storage/' . $dataPost->thumbnail) : asset('images/no-images.jpg') }}"
                        onerror="this.onerror=null;this.src='{{ asset('images/no-images.jpg') }}';"
                        alt="{{ $dataPost->title }}" class="w-full h-60 object-cover rounded-t-xl">

                    <div class="px-6 py-5">
                        <h2 class="text-2xl sm:text-3xl font-semibold text-gray-800 mb-2">
                            {{ $dataPost->title }}
                        </h2>
                        <p class="text-sm text-gray-500 mb-4">
                            Diposting pada: {{ $dataPost->created_at->format('d M Y') }}
                        </p>
                        <div class="prose prose-sm sm:prose base text-gray-700 max-w-none">
                            <p>
                                {{ $dataPost->content }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
