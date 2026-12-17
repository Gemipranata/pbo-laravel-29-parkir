<?php

namespace Tests\Unit;

use App\Domain\Parking\FourWheeler;
use App\Domain\Parking\ParkingVehicle;
use App\Domain\Parking\TwoWheeler;
use App\Models\Vehicle;
use InvalidArgumentException;
use Tests\TestCase;

class ParkingVehicleTest extends TestCase
{
    public function test_two_wheeler_kategori_tarif_motor(): void
    {
        $v = new TwoWheeler('b 1234 abc', 'motor', 'Budi');
        $this->assertEquals('motor', $v->getTariffCategory());
        $this->assertEquals('B 1234 ABC', $v->getPlateNumber()); // normalisasi uppercase
        $this->assertEquals('kecil', $v->estimatedSlotSize());
    }

    public function test_four_wheeler_kategori_tarif_mobil(): void
    {
        $v = new FourWheeler('B 9999 XYZ', 'mobil', 'Siti');
        $this->assertEquals('mobil', $v->getTariffCategory());
        $this->assertEquals('besar', $v->estimatedSlotSize());
    }

    public function test_polymorphism_describe_berbeda_tiap_subclass(): void
    {
        $motor = new TwoWheeler('D 1111 AA', 'motor', 'Andi');
        $mobil = new FourWheeler('D 2222 BB', 'mobil', 'Ani');

        $this->assertStringContainsString('Motor', $motor->describe());
        $this->assertStringContainsString('Mobil', $mobil->describe());
    }

    public function test_encapsulation_nopol_tidak_boleh_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new TwoWheeler('   ', 'motor', 'Budi');
    }

    public function test_encapsulation_jenis_tidak_valid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new TwoWheeler('B 1', 'truk', 'Budi');
    }

    public function test_setter_bisa_diubah_dengan_validasi(): void
    {
        $v = new TwoWheeler('B 1', 'motor', 'Budi');
        $v->setOwnerName('  Budi Baru  ');
        $this->assertEquals('Budi Baru', $v->getOwnerName());
    }

    public function test_from_model_membangun_subclass_yang_benar(): void
    {
        $model = new Vehicle(['plate_number' => 'B 5', 'vehicle_type' => 'mobil', 'owner_name' => 'X']);
        $this->assertInstanceOf(FourWheeler::class, ParkingVehicle::fromModel($model));
        $this->assertInstanceOf(ParkingVehicle::class, ParkingVehicle::fromModel($model));
    }
}
