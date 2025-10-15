@extends('layouts.admin')

@section('title', 'Admin - Data Siswa')

@section('content')

    <x-admin.ui.table :data="$dataStudent" :columns="[
        'name_student' => 'Nama Siswa',
        'code_student' => 'No Induk',
        'nisn' => 'NISN',
        'place_of_birth' => 'Tempat Lahir',
        'date_of_birth_formatted' => 'Tanggal Lahir',
        'user_name' => 'Ortu/Wali',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>
            <x-admin.ui.buttons @click="$dispatch('open-create-student')">
                + Data
            </x-admin.ui.buttons>

            {{-- <x-admin.ui.buttons variant="success">
                <a href="{{ route('admin.student.export') }}">Export Excel</a>
            </x-admin.ui.buttons> --}}

            {{-- <x-admin.ui.buttons variant="danger">
                <a href="{{ route('admin.student.destroyAll') }}">Hapus Semua</a>
            </x-admin.ui.buttons> --}}

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>
            <x-admin.ui.buttons variant="primary" size="sm"
                @click="$dispatch('open-edit-student', {
                    id: row.id,
                    user_id: row.user_id,
                    name: row.name_student,
                    code_student: row.code_student,
                    nisn: row.nisn,
                    place_of_birth: row.place_of_birth,
                    date_of_birth: row.date_of_birth,
                    gender: row.gender,
                    religion: row.religion,
                    hobbies: row.hobbies,
                    aspiration: row.aspiration,
                    address: row.address,
                    images_src: row.images_src,
                    status: row.status,
                })">
                Edit
            </x-admin.ui.buttons>

            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-student', { id: row.id, name: row.name_student })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>

    {{-- Create Student --}}
    <x-admin.ui.modals name="create-student">

        <div class="mb-4 border-b">
            <h2 class="text-lg font-semibold">Tambah Data Siswa</h2>
        </div>


        <form method="POST" action="{{ route('admin.student.store') }}" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="status" value="active" />

            <div class="grid grid-cols-2 gap-4 mb-4">
                <x-admin.ui.input-select label="Nama Orang Tua" name="user_id" :options="$dataUserStudent->pluck('name', 'id')"
                    selected="Pilih Orang Tua" />

                <x-admin.ui.inputs label="Nama Siswa" name="name_student" />
                <x-admin.ui.inputs label="NISN" name="nisn" maxlength="10" />
                <x-admin.ui.inputs label="Tempat Lahir" name="place_of_birth" />
                <x-admin.ui.inputs label="Tanggal Lahir" type="date" name="date_of_birth" />
                <x-admin.ui.input-select label="Jenis Kelamin" name="gender" :options="[
                    'l' => 'Laki-laki',
                    'p' => 'Perempuan',
                ]" selected="Select" />
                <x-admin.ui.input-select label="Agama" name="religion" :options="[
                    'islam' => 'Islam',
                    'christian' => 'Kristen',
                    'budha' => 'Budha',
                    'hindu' => 'Hindhu',
                    'konghucu' => 'Konghuchu',
                ]" selected="Select" />
                <x-admin.ui.inputs label="Hobi" name="hobbies" />
                <x-admin.ui.inputs label="Cita-cita" name="aspiration" />
                <x-admin.ui.input-area label="Alamat" name="address" placeholder="Silahkan isi alamat siswa..."
                    rows="2" />
            </div>

            <div>
                <x-admin.ui.input-files name="images_src" label="Upload Foto Siswa" accept="image/png,image/jpeg,image/webp"
                    hint="Support: PNG, JPG, Max 2MB" />
            </div>


            <div class="flex justify-end gap-4 border-t pt-2">
                <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-create-student')">
                    Batal
                </x-admin.ui.buttons>
                <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
            </div>
        </form>
    </x-admin.ui.modals>


    {{-- Edit Student --}}
    <div x-data="{
        modalIsOpen: false,
        studentUser: '',
        studentId: null,
        studentName: '',
        codeStudent: '',
        studentNISN: '',
        placeOfBirth: '',
        dateOfBirth: '',
        gendeR: '',
        religioN: '',
        hobbieS: '',
        aspiratioN: '',
        addresS: '',
        studentStat: '',

    }"
        @open-edit-student.window="
        modalIsOpen = true;
        studentUser = $event.detail.user_id;
        studentId = $event.detail.id;
        studentName = $event.detail.name;
        codeStudent = $event.detail.code_student;
        studentNISN = $event.detail.nisn;
        placeOfBirth = $event.detail.place_of_birth;
        dateOfBirth = $event.detail.date_of_birth;
        gendeR = $event.detail.gender;
        religioN = $event.detail.religion;
        hobbieS = $event.detail.hobbies;
        aspiratioN = $event.detail.aspiration;
        addresS = $event.detail.address;
        studentStat = $event.detail.status;
    "
        @close-edit-student.window="modalIsOpen = false">

        <div x-show="modalIsOpen" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4">

            <div class="bg-white rounded shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">

                <div class="mb-4 border-b">
                    <h2 class="text-lg font-semibold">Edit Data Siswa</h2>
                </div>

                <form :action="`{{ route('admin.student.update', ':id') }}`.replace(':id', studentId)" method="POST"
                    class="w-full">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <x-admin.ui.input-select label="Nama Orang Tua" name="user_id" :options="$dataUserStudent->pluck('name', 'id')"
                            selected="studentUser" x-model="studentUser" disabled readonly />

                        <x-admin.ui.inputs label="Nama Siswa" name="name_student" x-model="studentName" />

                        <x-admin.ui.inputs label="NISN" name="nisn" maxlength="10" x-model="studentNISN" />

                        <x-admin.ui.inputs label="NIS" name="code_student" x-model="codeStudent" />

                        <x-admin.ui.inputs label="Tempat Lahir" name="place_of_birth" x-model="placeOfBirth" />

                        <x-admin.ui.inputs label="Tanggal Lahir" type="date" name="date_of_birth"
                            x-model="dateOfBirth" />

                        <x-admin.ui.input-select label="Jenis Kelamin" name="gender" :options="[
                            'l' => 'Laki-laki',
                            'p' => 'Perempuan',
                        ]" selected="gendeR"
                            x-model="gendeR" />

                        <x-admin.ui.input-select label="Agama" name="religion" :options="[
                            'islam' => 'Islam',
                            'christian' => 'Kristen',
                            'budha' => 'Budha',
                            'hindu' => 'Hindhu',
                            'konghucu' => 'Konghuchu',
                        ]" selected="religioN"
                            x-model="religioN" />

                        <x-admin.ui.inputs label="Hobi" name="hobbies" x-model="hobbieS" />

                        <x-admin.ui.inputs label="Cita-cita" name="aspiration" x-model="aspiratioN" />

                        <x-admin.ui.input-area label="Alamat" name="address" placeholder="Silahkan isi alamat siswa..."
                            rows="2" x-model="addresS" />

                        <x-admin.ui.input-select label="Status" name="status" :options="[
                            'active' => 'Aktif',
                            'inactive' => 'Tidak Aktif',
                        ]" selected="studentStat"
                            x-model="studentStat" />
                    </div>

                    <div class="flex justify-end gap-4 border-t pt-2">

                        <x-admin.ui.buttons variant="outline" @click.prevent="modalIsOpen = false">
                            Batal
                        </x-admin.ui.buttons>

                        <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete --}}
    <div x-data="{
        modalIsOpen: false,
        studentId: null,
        studentName: ''
    }"
        @open-delete-student.window="
        modalIsOpen = true;
        studentId = $event.detail.id;
        studentName = $event.detail.name;
    "
        @close-delete-student.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>

            <div class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus siswa <strong x-text="studentName"></strong>?</p>

                <p class="mb-2">Semua data yang berkaitan akan ikut terhapus.</p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <x-admin.ui.buttons type="button" variant="secondary" @click="modalIsOpen = false">
                        Batal
                    </x-admin.ui.buttons>

                    <form :action="`{{ route('admin.student.destroy', ':id') }}`.replace(':id', studentId)" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>


@endsection
