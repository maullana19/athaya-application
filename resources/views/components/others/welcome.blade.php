@props([
    'name' => 'Pengguna',
])

<div class="w-full py-2">
    <div class="flex items-center space-x-4">
        <div>
            <h2 class="text-xl font-semibold">Selamat datang, {{ $name }}!</h2>
        </div>
    </div>
</div>
