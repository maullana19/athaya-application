<?php

namespace App\Exports;

use App\Models\ManualPayment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ManualPaymentExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return ManualPayment::with('bill')->get();
    }

    public function map($manualPayments): array
    {
        return [
            $manualPayments->id,
            $manualPayments->transfer_date?->format('d-m-Y'),
            $manualPayments->status,
            $manualPayments->bill->amount,
            $manualPayments->bill->paid_amount,
            $manualPayments->bill->remaining_amount,
            $manualPayments->verified_by,
            $manualPayments->updated_at,

        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'TGL TRANSFER',
            'STATUS',
            'TOTAL PEMBAYARAN',
            'TERBAYAR',
            'SISA BAYAR',
            'BILL ID',
            'DIVERIFIKASI',
            'TGL DIUPDATE',
        ];
    }
}
