@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-6 py-3 text-sm shadow-sm m-3">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-6 py-3 text-sm shadow-sm m-3">
        {{ session('error') }}
    </div>
@endif
