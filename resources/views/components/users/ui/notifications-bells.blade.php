@props(['notifications', 'filter' => null])

@php
    $unreadCount = $notifications->whereNull('read_at')->count();
@endphp

<div x-data="{ open: false }" class="relative">
    <button @click="open = !open"
        class="relative bg-gray-50 rounded-full shadow p-2 border focus:outline focus:outline-emerald-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-gray-700" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m10.827 5.465l-.435-2.324m.435 2.324a5.34 5.34 0 0 1 6.033 4.333l.331 1.769c.44 2.345 2.383 2.588 2.6 3.761c.11.586.22 1.171-.31 1.271l-12.7 2.377c-.529.099-.639-.488-.749-1.074C5.813 16.73 7.538 15.8 7.1 13.455c-.219-1.169.218 1.162-.33-1.769a5.34 5.34 0 0 1 4.058-6.221Zm-7.046 4.41c.143-1.877.822-3.461 2.086-4.856m2.646 13.633a3.472 3.472 0 0 0 6.728-.777l.09-.5z" />
        </svg>
        @if ($unreadCount)
            <span class="absolute top-0 right-0 inline-block w-2 h-2 bg-red-500 rounded-full"></span>
        @endif
    </button>

    <div x-show="open" @click.outside="open = false"
        class="absolute right-0 mt-2 w-64 bg-white rounded-b-lg shadow-xl z-50">

        <div class="flex items-center gap-2 p-4 bg-emerald-600 font-semibold border rounded-t-lg text-white">
            <span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"
                        d="m10.827 5.465l-.435-2.324m.435 2.324a5.34 5.34 0 0 1 6.033 4.333l.331 1.769c.44 2.345 2.383 2.588 2.6 3.761c.11.586.22 1.171-.31 1.271l-12.7 2.377c-.529.099-.639-.488-.749-1.074C5.813 16.73 7.538 15.8 7.1 13.455c-.219-1.169.218 1.162-.33-1.769a5.34 5.34 0 0 1 4.058-6.221Zm-7.046 4.41c.143-1.877.822-3.461 2.086-4.856m2.646 13.633a3.472 3.472 0 0 0 6.728-.777l.09-.5z" />
                </svg></span>
            Notifikasi
        </div>

        <ul class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notif)
                <x-users.ui.notification-card :title="$notif->data['title'] ?? 'Notifikasi'" :message="$notif->data['message'] ?? null" :timestamp="$notif->created_at" :link="isset($notif->data['bill_id']) ? route('user.payment.form', $notif->data['bill_id']) : null"
                    :read="$notif->read_at !== null" />
            @empty
                <p class="text-gray-500 text-sm text-center py-6">Tidak ada notifikasi.
                    {{ $filter === 'unread' ? 'belum dibaca' : '' }}
                </p>
            @endforelse


        </ul>
        <div class="p-3 text-center bg-gray-100 ">
            <a href="{{ route('user.notification.show') }}"
                class="text-sm text-emerald-600 font-semibold hover:underline">Lihat
                Semua</a>
        </div>
    </div>
</div>
