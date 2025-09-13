<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return User::with('profile')->get();
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->aggrement,
            $user->profile->phone ?? '',
            $user->profile->address ?? '',
            $user->profile->birthdate ?? '',
            $user->profile->gender ?? '',
            $user->created_at,
            $user->updated_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'NAMA USER',
            'EMAIL',
            'AGGREMENT',
            'NO HP',
            'ALAMAT',
            'TGL LAHIR',
            'JNS KELAMIN',
            'DIBUAT TGL',
            'TERAKHIR DIUBAH',
        ];
    }
}
