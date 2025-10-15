<?php

namespace App\Exports;

use App\Models\Bill;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BillsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Bill::with('student', 'services')->get();
    }

    public function map($bill): array
    {
        return [
            $bill->id,
            $bill->amount,
            $bill->paid_amount,
            $bill->remaining_amount,
            $bill->start_date,
            $bill->end_date,
            $bill->status,
            $bill->student->name_student,
            $bill->updated_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'TOTAL TAGIHAN',
            'DIBAYAR',
            'SISA BAYAR',
            'TGL AWAL',
            'TGL AKHIR',
            'STATUS',
            'NAMA SISWA',
            'TERAKHIR DIUBAH',
        ];
    }
}
