@props([
    'action' => '#',
    'method' => 'POST',
    'student' => null,
])

<form action="{{ $action }}" method="POST" class="space-y-4 overflow-y-auto h-96 px-4 shadow-inner">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 ">
        <div class="space-y-2">
            <x-input-label for="name">Nama Lengkap Siswa</x-input-label>
            <x-text-input type="text" name='name_student' class="w-full" required />
        </div>

        <div class="space-y-2">
            <x-input-label>Nama Panggilan</x-input-label>
            <x-text-input type="text" class="w-full" required />
        </div>

        <div class="space-y-2">
            <x-input-label for="kelas">Tanggal Lahir</x-input-label>
            <x-text-input type="date" class="w-full" />
        </div>

        <div class="space-y-2">
            <x-input-label>Usia</x-input-label>
            <x-text-input type="text" class="w-full" required />
        </div>

        <div class="space-y-2">
            <x-input-label>Jenis Kelamin</x-input-label>
            <x-select id="gender" name="gender" :options="[
                'male' => 'Laki-laki',
                'female' => 'Perempuan',
            ]" selected="male" />
        </div>

        <div class="space-y-2">
            <x-input-label>NIK</x-input-label>
            <x-text-input type="text" class="w-full" required />
        </div>

        <div class="space-y-2">
            <x-input-label>No.KK</x-input-label>
            <x-text-input type="text" class="w-full" required />
        </div>

        <div class="space-y-2">
            <x-input-label>No.Akte</x-input-label>
            <x-text-input type="text" class="w-full" required />
        </div>

        <div class="space-y-2">
            <x-input-label>Agama</x-input-label>
            <x-select id="religion" name="religion" :options="[
                'islam' => 'Islam',
                'christian' => 'Krister',
                'hindhu' => 'Hindu',
                'budha' => 'Budha',
                'konghucu' => 'Konghuchu',
            ]" selected="islam" />
        </div>

        <div class="space-y-2">
            <x-input-label>Alamat Tinggal Saat Ini</x-input-label>
            <x-text-input type="text" required class="w-full" />
        </div>

        <div class="space-y-2">
            <x-input-label>Hobi Anak</x-input-label>
            <x-text-input type="text" required class="w-full" />
        </div>

        <div class="space-y-2">
            <x-input-label>Cita-Cita</x-input-label>
            <x-text-input type="text" required class="w-full" />
        </div class="space-y-2">

        <div class="space-y-2">
            <x-input-label>Anak Ke</x-input-label>
            <x-text-input type="text" required class="w-full" />
        </div>

    </div>

    <hr />

    <div>
        <h1 class="font-semibold text-lg mb-4">Data Ayah</h1>

        <div class="grid lg:grid-cols-2 gap-5">
            <div class="space-y-2">
                <x-input-label>Nama Lengkap</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>
            <div class="space-y-2">
                <x-input-label>No. NIK Ayah</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>
            <div class="space-y-2">
                <x-input-label>Tanggal Lahir</x-input-label>
                <x-text-input type="date" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Pendidikan Terakhir</x-input-label>
                <x-select id="last_education_father" name="last_education_father" :options="[
                    'sd' => 'SD',
                    'smp' => 'SMP',
                    'sma' => 'SMA',
                    's1' => 'Sarjana 1',
                    's2' => 'Sarjana 2',
                ]" selected="sd" />
            </div>

            <div class="space-y-2">
                <x-input-label>Pekerjaan</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Penghasilan Perbulan</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Keadaan Jasmani</x-input-label>
                <x-select id="pyshical_condition_father" name="pcf" :options="[
                    'healthy' => 'Sehat',
                    'defect' => 'Cacat',
                ]" selected="healthy" />
            </div>

            <div class="space-y-2">
                <x-input-label>No. HP</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>
        </div>
    </div>

    <hr />

    <div>
        <h1 class="font-semibold text-lg mb-4">Data Ibu</h1>

        <div class="grid lg:grid-cols-2 gap-5">
            <div class="space-y-2">
                <x-input-label>Nama Lengkap</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>No. NIK Ayah</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Tanggal Lahir</x-input-label>
                <x-text-input type="date" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Pendidikan Terakhir</x-input-label>
                <x-select id="last_education_father" name="last_education_father" :options="[
                    'sd' => 'SD',
                    'smp' => 'SMP',
                    'sma' => 'SMA',
                    's1' => 'Sarjana 1',
                    's2' => 'Sarjana 2',
                ]" selected="sd" />
            </div>

            <div class="space-y-2">
                <x-input-label>Pekerjaan</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Penghasilan Perbulan</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Keadaan Jasmani</x-input-label>
                <x-select id="pyshical_condition_mother" name="pcm" :options="[
                    'healthy' => 'Sehat',
                    'defect' => 'Cacat',
                ]" selected="healthy" />
            </div>

            <div class="space-y-2">
                <x-input-label>No. HP</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Email</x-input-label>
                <x-text-input type="email" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>Status Pernikahan</x-input-label>
                <x-select id="marital_status" name="marital_status" :options="[
                    'good' => 'Baik',
                    'devorce' => 'Bercerai',
                    'father_has_passed_away' => 'Ayah telah meninggal',
                    'mother_has_passed_away' => 'Ibu telah meninggal',
                    'both_of_them_have_passed away.' => 'Keduanya telah meninggal',
                ]" selected="good" />
            </div>
        </div>
    </div>

    <div>
        <h1 class="font-semibold text-lg mb-4">Isilah Pertanyaan berikut dengan benar.</h1>

        <div class="grid grid-cols-1 gap-3">
            <div class="space-y-2">
                <x-input-label>1. Dari manakah Bapak/Ibu mengetahui adanya sekolah Paud Athaya?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>2. Mengapa PAUD ATHAYA menjadi pilihan Bapak/Ibu sebagai sekolah untuk anak
                    bapak/ibu?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>3. Apakah yang Bapak/Ibu harapkan dari kami sebagai pendidik anak
                    Bapak/Ibu?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>4. Adakah pesan dari Bapak/Ibu untuk guru-guru kami sebagai pendidik anak
                    Bapak/ibu?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>5. Adakah riwayat penyakit yang diderita oleh anak Bapak/Ibu?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>6. Apakah data anak di kartu keluarga dan AKTE kelahiran sama?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>7. Berapa tahunkah Bapak/Ibu berencana menyekolahkan anak Bapak/Ibu di PAUD
                    ATHAYA?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>

            <div class="space-y-2">
                <x-input-label>8. Rencana Bapak/Ibu Tahun berapakah anak masuk Sekolah Dasar (SD)?</x-input-label>
                <x-text-input type="text" class="w-full" required />
            </div>
        </div>
    </div>
    <hr />
    <div class="flex justify-between items-center">
        <small>Pastikan semua data yang diisi benar.</small>
        <x-primary-button type="submit">
            Simpan
        </x-primary-button>
    </div>
</form>
