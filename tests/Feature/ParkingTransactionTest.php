<?php

namespace Tests\Feature;

use App\Exceptions\ParkingAreaFullException;
use App\Exceptions\VehicleAlreadyParkedException;
use App\Models\ParkingArea;
use App\Models\ParkingRate;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\ParkingCapacityManager;
use App\Services\ParkingTransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParkingTransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;
    private ParkingTransactionService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::create([
            'name' => 'Petugas', 'email' => 'p@test.com',
            'password' => bcrypt('password'), 'role' => 'petugas',
        ]);

        ParkingRate::create([
            'vehicle_type' => 'mobil', 'base_fee' => 5000,
            'per_hour_fee' => 3000, 'max_hours' => null,
            'overtime_fee' => 0, 'is_active' => true,
        ]);
        ParkingRate::create([
            'vehicle_type' => 'motor', 'base_fee' => 2000,
            'per_hour_fee' => 1000, 'max_hours' => null,
            'overtime_fee' => 0, 'is_active' => true,
        ]);

        $this->service = app(ParkingTransactionService::class);
    }

    private function vehicle(string $plate = 'B 1 TEST', string $type = 'mobil'): Vehicle
    {
        return Vehicle::create([
            'plate_number' => $plate, 'vehicle_type' => $type,
            'owner_name' => 'Owner', 'created_by' => $this->petugas->id,
        ]);
    }

    private function area(int $capacity = 5, string $type = 'semua'): ParkingArea
    {
        return ParkingArea::create([
            'name' => 'Area ' . uniqid(), 'vehicle_type' => $type,
            'capacity' => $capacity, 'status' => 'aktif',
        ]);
    }

    public function test_check_in_membuat_tiket_dengan_kode_unik(): void
    {
        $this->vehicle();
        $area = $this->area();

        $ticket = $this->service->checkIn('b 1 test', $area->id, $this->petugas);

        $this->assertStringStartsWith('TKT-', $ticket->ticket_code);
        $this->assertEquals('parkir', $ticket->status);
        $this->assertEquals($area->id, $ticket->parking_area_id);
        $this->assertEquals(1, $area->fresh()->occupiedSlots());
    }

    public function test_check_in_tanpa_area_mendeteksi_slot_terbaik(): void
    {
        $this->vehicle('B 2 AUTO', 'mobil');
        $kecil = $this->area(2);
        $besar = $this->area(10);

        $ticket = $this->service->checkIn('B 2 AUTO', null, $this->petugas);

        $this->assertEquals($besar->id, $ticket->parking_area_id);
    }

    public function test_kendaraan_tidak_boleh_punya_dua_tiket_aktif(): void
    {
        $this->vehicle();
        $area = $this->area();

        $this->service->checkIn('B 1 TEST', $area->id, $this->petugas);

        $this->expectException(VehicleAlreadyParkedException::class);
        $this->service->checkIn('B 1 TEST', $area->id, $this->petugas);
    }

    public function test_area_penuh_ditolak(): void
    {
        $this->vehicle('B 1 TEST');
        $this->vehicle('B 2 TEST');
        $area = $this->area(1);

        $this->service->checkIn('B 1 TEST', $area->id, $this->petugas);

        $this->expectException(ParkingAreaFullException::class);
        $this->service->checkIn('B 2 TEST', $area->id, $this->petugas);
    }

    public function test_area_tidak_menerima_tipe_kendaraan(): void
    {
        $this->vehicle('B 1 TEST', 'mobil');
        $area = $this->area(5, 'motor'); // khusus motor

        $this->expectException(\App\Exceptions\InvalidParkingTransactionException::class);
        $this->service->checkIn('B 1 TEST', $area->id, $this->petugas);
    }

    public function test_check_out_menghitung_durasi_biaya_dan_pembayaran(): void
    {
        $this->vehicle();
        $area = $this->area();

        $ticket = $this->service->checkIn('B 1 TEST', $area->id, $this->petugas);

        // Mundurkan waktu masuk 2 jam 30 menit untuk simulasi durasi
        $ticket->update(['check_in_at' => now()->subMinutes(150)]);

        $done = $this->service->checkOut($ticket->ticket_code, 'tunai', $this->petugas);

        $this->assertEquals('keluar', $done->status);
        $this->assertEquals(150, $done->duration_minutes);
        // 150 menit -> 3 jam: 5000 + 3*3000 = 14000
        $this->assertEquals(14000.0, (float) $done->total_fee);
        $this->assertNotNull($done->payment);
        $this->assertEquals('lunas', $done->payment->status);
        $this->assertEquals(0, $area->fresh()->occupiedSlots()); // slot kembali kosong
    }

    public function test_check_out_tiket_yang_sudah_keluar_ditolak(): void
    {
        $this->vehicle();
        $area = $this->area();
        $ticket = $this->service->checkIn('B 1 TEST', $area->id, $this->petugas);

        $this->service->checkOut($ticket->ticket_code, 'tunai', $this->petugas);

        $this->expectException(\App\Exceptions\ParkingTicketNotFoundException::class);
        $this->service->checkOut($ticket->ticket_code, 'tunai', $this->petugas);
    }

    public function test_kendaraan_belum_terdaftar_ditolak(): void
    {
        $this->expectException(\App\Exceptions\InvalidParkingTransactionException::class);
        $this->service->checkIn('ZZ 9999 ZZ', null, $this->petugas);
    }
}
