<?php

namespace App\Interfaces;

use App\Models\ParkingRate;

interface TariffCalculatorInterface
{
    /**
     * Hitung total biaya parkir berdasarkan durasi dan tarif yang berlaku.
     *
     * @param int $durationMinutes Durasi parkir dalam menit.
     * @param ParkingRate $rate Tarif parkir yang aktif untuk jenis kendaraan.
     * @return float Total biaya parkir.
     */
    public function calculateFee(int $durationMinutes, ParkingRate $rate): float;
}
