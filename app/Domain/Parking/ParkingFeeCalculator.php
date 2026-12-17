<?php

namespace App\Domain\Parking;

use App\Interfaces\TariffCalculatorInterface;
use App\Models\ParkingRate;
use App\Traits\FormatsCurrency;
use InvalidArgumentException;

/**
 * Menghitung biaya parkir berdasarkan tarif dan durasi.
 * Mengimplementasikan TariffCalculatorInterface (interface).
 */
final class ParkingFeeCalculator implements TariffCalculatorInterface
{
    use FormatsCurrency;

    /**
     * Tarif dihitung per jam penuh (dibulatkan ke atas).
     * Jika durasi melebihi max_hours, kelebihan jam memakai overtime_fee.
     */
    public function calculateFee(int $durationMinutes, ParkingRate $rate): float
    {
        if ($durationMinutes < 0) {
            throw new InvalidArgumentException('Durasi parkir tidak boleh negatif.');
        }

        if ($durationMinutes === 0) {
            return (float) $rate->base_fee;
        }

        $hours = (int) ceil($durationMinutes / 60);
        $fee = (float) $rate->base_fee + ($hours * (float) $rate->per_hour_fee);

        if ($rate->max_hours !== null && $hours > $rate->max_hours) {
            $overtimeHours = $hours - $rate->max_hours;
            $fee += $overtimeHours * (float) $rate->overtime_fee;
        }

        return round($fee, 2);
    }

    /**
     * Ringkasan rincian biaya untuk struk/struk digital.
     */
    public function breakdown(int $durationMinutes, ParkingRate $rate): array
    {
        $hours = (int) ceil(max(1, $durationMinutes) / 60);

        return [
            'base_fee' => (float) $rate->base_fee,
            'hours' => $hours,
            'per_hour_fee' => (float) $rate->per_hour_fee,
            'hourly_total' => $hours * (float) $rate->per_hour_fee,
            'max_hours' => $rate->max_hours,
            'overtime_hours' => $rate->max_hours !== null ? max(0, $hours - $rate->max_hours) : 0,
            'overtime_fee' => $rate->max_hours !== null ? max(0, $hours - $rate->max_hours) * (float) $rate->overtime_fee : 0,
            'total' => $this->calculateFee($durationMinutes, $rate),
        ];
    }

    /**
     * Total biaya yang sudah diformat Rupiah (memakai trait FormatsCurrency).
     */
    public function formattedTotal(int $durationMinutes, ParkingRate $rate): string
    {
        return $this->formatRupiah($this->calculateFee($durationMinutes, $rate));
    }
}
