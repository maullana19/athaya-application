<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Student::with('user')->get();
    }

    public function map($student): array
    {
        return [
            $student->id,
            $student->name_student,
            $student->code_student,
            $student->nisn,
            $student->place_of_birth,
            $student->date_of_birth?->format('d-m-Y'),
            $student->gender,
            $student->religion,
            $student->address,
            $student->hobbies,
            $student->aspiration,
            $student->status,
            $student->user?->name,
            $student->created_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Siswa',
            'NIS',
            'NISN',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Agama',
            'Alamat',
            'Hobi',
            'Cita-cita',
            'Orang Tua/Wali',
            'Status',
            'Dibuat Tgl'
        ];
    }
}
