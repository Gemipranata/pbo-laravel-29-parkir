<?php

namespace App\Traits;

trait FormatsCurrency
{
    /**
     * Format angka menjadi mata uang Rupiah, contoh: Rp 5.000
     */
    public function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
