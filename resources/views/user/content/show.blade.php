@extends('layouts.user')

@section('title', 'Informasi')

@section('content-user')
    <section class="py-3 max-w-lg mx-auto">
        {{-- Navigasi --}}
        <div class="mb-4">
            <x-users.ui.navigation-detail titleCenter="Informasi" backUrl="{{ route('user.home.view') }}" />
        </div>

        {{-- Artikel --}}
        <article class="bg-white rounded-xl border border-gray-200 shadow overflow-hidden">
            {{-- Gambar Header --}}
            <img src="{{ $dataPost->thumbnail ? asset('storage/' . $dataPost->thumbnail) : asset('images/no-images.jpg') }}"
                onerror="this.onerror=null;this.src='{{ asset('images/no-images.jpg') }}';" alt="{{ $dataPost->title }}"
                class="w-full h-56 sm:h-64 object-cover">

            {{-- Konten --}}
            <div class="px-5 py-6 sm:px-6 sm:py-7 space-y-4">
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800 leading-snug">
                    {{ $dataPost->title }}
                </h1>

                <p class="text-xs text-gray-500">
                    Diposting pada: <span class="font-medium">{{ $dataPost->created_at->format('d M Y') }}</span>
                </p>

                <div class="text-sm sm:text-base text-gray-700 leading-relaxed space-y-3">
                    {!! nl2br(e($dataPost->content)) !!}
                </div>
            </div>
        </article>
    </section>
@endsection
