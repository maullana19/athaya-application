<?php

namespace App;

trait HasFormattedRupiah
{
    /**
     * Format angka ke format Rupiah
     *
     * @param  int|float|null  $value
     * @return string
     */

    public function formatRupiah($value): string
    {
        if ($value === null) {
            return '-';
        }

        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}
