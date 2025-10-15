@extends('layouts.user')

@section('title', 'Notifikasi')

@section('content-user')
    <div class="max-w-lg mx-auto space-y-6">

        <div>
            <x-users.ui.navigation-detail titleCenter="Notifikasi" backUrl="{{ route('user.home.view') }}">

                <div class="flex flex-col space-y-2">

                    <form action="{{ route('user.notification.markAllRead') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="flex items-center text-start gap-2 text-sm hover:underline hover:text-emerald-600">
                            <span><svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24">
                                    <g class="check-outline">
                                        <path fill="currentColor" fill-rule="evenodd"
                                            d="M19.696 6.282a1 1 0 0 1 .022 1.414L10.313 17.4a1.4 1.4 0 0 1-2.01 0l-4.021-4.148a1 1 0 1 1 1.436-1.392l3.59 3.703l8.974-9.259a1 1 0 0 1 1.414-.022"
                                            class="Vector" clip-rule="evenodd" />
                                    </g>
                                </svg></span>
                            Tandai Semua Telah Dibaca
                        </button>
                    </form>

                    <form action="{{ route('user.notification.deleteAll') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="flex items-center gap-2 text-sm text-red-600">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2">
                                        <path stroke-dasharray="24" stroke-dashoffset="24"
                                            d="M12 20h5c0.5 0 1 -0.5 1 -1v-14M12 20h-5c-0.5 0 -1 -0.5 -1 -1v-14">
                                            <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.4s"
                                                values="24;0" />
                                        </path>
                                        <path stroke-dasharray="20" stroke-dashoffset="20" d="M4 5h16">
                                            <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.4s"
                                                dur="0.2s" values="20;0" />
                                        </path>
                                        <path stroke-dasharray="8" stroke-dashoffset="8" d="M10 4h4M10 9v7M14 9v7">
                                            <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s"
                                                dur="0.2s" values="8;0" />
                                        </path>
                                    </g>
                                </svg>
                            </span> Hapus semua notifikasi
                        </button>
                    </form>

                </div>


            </x-users.ui.navigation-detail>
        </div>

        {{-- Filter --}}
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('user.notification.show') }}"
                class="{{ !$filter ? 'font-semibold bg-emerald-600 text-white rounded-lg p-2' : 'text-gray-600 rounded-lg p-2' }}">
                Semua
            </a>
            <a href="{{ route('user.notification.show', ['filter' => 'unread']) }}"
                class="{{ $filter === 'unread' ? 'font-semibold bg-emerald-600 text-white rounded-lg p-2' : 'bg-gray-200 text-gray-600 rounded-lg p-2' }}">
                Belum Dibaca
            </a>
        </div>

        {{-- Notifikasi --}}
        <div class="space-y-4">
            @forelse($notifications as $notif)
                <div class="border rounded-lg bg-white shadow-sm p-4 space-y-2">
                    <h2 class="text-sm font-semibold text-gray-700">{{ $notif->data['title'] ?? 'Notifikasi' }}</h2>
                    <p class="text-sm text-gray-600">{{ $notif->data['message'] ?? '' }}</p>
                    <p class="text-xs text-gray-400">{{ $notif->created_at->format('d M Y H:i') }}</p>
                    @if (!empty($notif->data['bill_id']))
                        <a href="{{ route('user.payment.form', $notif->data['bill_id']) }}"
                            class="text-sm text-blue-600 hover:underline">
                            Lihat Tagihan
                        </a>
                    @endif

                </div>
            @empty
                <p class="text-sm text-center text-gray-500">Belum ada notifikasi.</p>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="pt-4">
            {{ $notifications->links() }}
        </div>

    </div>
@endsection
