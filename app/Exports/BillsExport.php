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
        return Bill::with('student', 'service')->get();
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
            $bill->service->name_service,
            $bill->updated_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'TOTAL',
            'DIBAYAR',
            'SISA BAYAR',
            'PERIODE AWAL',
            'PERIODE AKHIR',
            'STATUS',
            'NAMA SISWA',
            'NAMA PEMBAYARAN',
            'TERAKHIR DIUBAH',
        ];
    }
}
