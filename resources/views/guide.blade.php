@extends('layouts.user')

@section('title', 'Tentang')

@section('content-user')
    <div class="min-h-screen p-5">
        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold">Penggunaan Aplikasi</h1>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Login / Daftar</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Untuk Menggunakan aplikasi Paud Athaya, Orang tua/Wali siswa diwajibkan memiliki Akun Email Aktif, sebagai
                contoh gmail, yahoo, dll.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Lupa Password</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Jika orang tua/wali, lupa password. Silahkan menuju halaman login dan tekan bagian
                <strong>Lupa Password</strong>. <br>
                Nantinya akan diarahkan kedalam halaman form untuk memasukan Alamat Email yang terdaftar pada aplikasi. <br>
                Cek secara berkala pada Inbox Email. Biasanya menunggu beberapa detik bahkan menit.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Halaman Home</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Pada halaman home, jika orang tua/wali sudah berhasil daftar dan memverifikasi emailnya, orang tua/wali
                bisa Masuk/Login dengan akun email yang sudah didaftarkan tsb. <br />
                Pada bagian halaman utama, akan muncul pendaftaran siswa, data siswa ini akan dijadikan sebagai data acuan
                pembayaran.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Tagihan & Pembayaran</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Jika siswa telah terdaftar, orang tua/wali bisa menunggu hingga tagihan dibuat oleh pihak Paud Athaya.
                <br />
                Jika Tagihan muncul, akan ada notifikasi pada icon lonceng yang tertera pada letak informasi Orang tua/wali,
                dan tagihan akan tersedia pada bagian menu <strong>Tagihan.</strong>
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Jenis Tagihan</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Saat tagihan muncul, akan ada beberapa informasi yang tertera seperti, Nama Pembayaran dan Nominal
                Pembayaran.
                Jenis tagihan meliputi, <strong>SPP, ESKUL, Map Raport,</strong> dan lain sebagainya. <br>
                Untuk nominal pembayaran sudah dihitung atau dijumlahkan berdasarkan masing-masing jenis pembayaran. <br>
                Sebagai contoh :
            <ul class="text-gray-800">
                <li>SPP - Rp 160.000</li>
                <li>Eskul - Rp 100.000</li>
            </ul>
            Total Nominalnya adalah : <strong>Rp 260.000</strong>
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Cara Pembayaran</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Jika tagihan sudah muncul seperti yang dijelaskan diatas, orang tua/wali bisa menekan tombol
                <strong>Bayar</strong>, yang nantinya akan diarahkan kehalaman formulir pembayaran. <br>
                Pada Formulir pembayaran, diharapkan Orang tua/wali membaca dengan teliti terlebih dahulu berapa total
                rincian
                tagihan yang akan dibayarkan oleh siswanya. <br>
                Jika sudah benar, Orang tua/Wali bisa Melalukan transfer ke Rekening tertera pada Formulir Pembayaran. <br>
                Dan simpan bukti pembayarannya sebagai Validasi jika sudah membayar.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Pembayaran Menyicil/Cicilan</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Untuk pembayaran cicilan, Orang tua/wali bisa mentransfer sebesar jumlah yang diinginkan terlebih dahulu.
                <br>
                Sebagai contoh : <br>
                Ada tagihan sebesar <strong>Rp 600.000</strong> (Sesuai dengan jumlah pembayaran), yang ditagihkan kepada
                Orang tua/wali
                dengan Nama Siswa <strong>Budi</strong>.
                Orang tua/wali ingin membayar terlebih dahulu sebesar <strong>Rp 300.000</strong>.
                Orang tua/wali cukup transfer dengan jumlah sesuai pembayaran kerekening yang tertera, dengan memasukan
                jumlah Nominal yang sudah disediakan. <br>
                Nantinya dari Pihak Paud Athaya akan menjadikannya sebagai <strong>Pembayaran menyicil/Cicilan</strong>.
                <br>
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Pembayaran Lunas</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Untuk pembayaran secara lunas, orang tua cukup transfer dan masukan nominal totalnya. Silahkan tunggu hingga
                verifikasi pembayaran selesai. Nantinya statusnya
                akan menjadi <strong>Lunas</strong>
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Informasi Lainnya</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Pada bagian bawah aplikasi terdapat, List Menu terkait kegiatan, berita, ataupun pengumuman mengenai Paud
                Athaya.
            </p>
        </div>
    </div>
@endsection
