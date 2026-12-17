<?php

namespace Tests\Unit;

use App\Domain\Parking\ParkingFeeCalculator;
use App\Models\ParkingRate;
use InvalidArgumentException;
use Tests\TestCase;

class ParkingFeeCalculatorTest extends TestCase
{
    private function rate(array $attrs = []): ParkingRate
    {
        $rate = new ParkingRate();
        $rate->vehicle_type = 'mobil';
        $rate->base_fee = 5000;
        $rate->per_hour_fee = 3000;
        $rate->max_hours = 8;
        $rate->overtime_fee = 5000;
        $rate->is_active = true;

        foreach ($attrs as $k => $v) {
            $rate->{$k} = $v;
        }

        return $rate;
    }

    public function test_hanya_tarif_dasar_untuk_durasi_nol(): void
    {
        $calc = new ParkingFeeCalculator();
        $this->assertEquals(5000.0, $calc->calculateFee(0, $this->rate()));
    }

    public function test_tagihan_dibulatkan_ke_jam_penuh(): void
    {
        $calc = new ParkingFeeCalculator();
        // 30 menit -> 1 jam: 5000 + 3000
        $this->assertEquals(8000.0, $calc->calculateFee(30, $this->rate()));
        // 61 menit -> 2 jam: 5000 + 6000
        $this->assertEquals(11000.0, $calc->calculateFee(61, $this->rate()));
    }

    public function test_tarif_lembur_melebihi_batas_waktu(): void
    {
        $calc = new ParkingFeeCalculator();
        // 9 jam, max 8 jam -> 1 jam lembur @5000: 5000 + 9*3000 + 5000 = 37000
        $this->assertEquals(37000.0, $calc->calculateFee(9 * 60, $this->rate()));
    }

    public function test_tanpa_batas_waktu_tidak_ada_lembur(): void
    {
        $calc = new ParkingFeeCalculator();
        // 20 jam tanpa max_hours: 5000 + 20*3000 = 65000
        $this->assertEquals(65000.0, $calc->calculateFee(20 * 60, $this->rate(['max_hours' => null, 'overtime_fee' => 0])));
    }

    public function test_durasi_negatif_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new ParkingFeeCalculator())->calculateFee(-10, $this->rate());
    }

    public function test_breakdown_rincian_biaya(): void
    {
        $calc = new ParkingFeeCalculator();
        $b = $calc->breakdown(9 * 60, $this->rate());

        $this->assertEquals(9, $b['hours']);
        $this->assertEquals(1, $b['overtime_hours']);
        $this->assertEquals(5000.0, $b['overtime_fee']);
        $this->assertEquals(37000.0, $b['total']);
    }
}
