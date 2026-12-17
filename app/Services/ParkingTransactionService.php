<?php

namespace App\Services;

use App\Domain\Parking\ParkingFeeCalculator;
use App\Domain\Parking\ParkingVehicle;
use App\Exceptions\InvalidParkingTransactionException;
use App\Exceptions\ParkingTicketNotFoundException;
use App\Exceptions\VehicleAlreadyParkedException;
use App\Models\ParkingArea;
use App\Models\ParkingRate;
use App\Models\ParkingTicket;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service layer untuk proses bisnis transaksi parkir:
 * check-in, check-out, perhitungan biaya, dan pembayaran.
 */
class ParkingTransactionService
{
    public function __construct(
        private ParkingCapacityManager $capacityManager,
        private ParkingFeeCalculator $feeCalculator,
    ) {}

    /**
     * Proses kendaraan MASUK: validasi, buat tiket unik, update kapasitas.
     */
    public function checkIn(string $plateNumber, ?int $areaId, User $petugas): ParkingTicket
    {
        return DB::transaction(function () use ($plateNumber, $areaId, $petugas) {
            $vehicle = Vehicle::where('plate_number', strtoupper(trim($plateNumber)))->first();

            if (!$vehicle) {
                throw new InvalidParkingTransactionException(
                    "Kendaraan dengan nomor polisi '{$plateNumber}' belum terdaftar. Daftarkan terlebih dahulu."
                );
            }

            // PENCEGAHAN TIKET GANDA: satu kendaraan hanya boleh 1 tiket aktif
            if ($vehicle->isParked()) {
                $active = $vehicle->activeTicket;
                throw new VehicleAlreadyParkedException($vehicle->plate_number, $active->ticket_code);
            }

            // Objek domain untuk validasi & kategorisasi tarif (polymorphism)
            $domainVehicle = ParkingVehicle::fromModel($vehicle);

            $area = $this->resolveArea($areaId, $domainVehicle->getTariffCategory());

            $this->capacityManager->assertCanAccommodate($area, $domainVehicle->getTariffCategory());

            $ticket = ParkingTicket::create([
                'ticket_code' => $this->generateTicketCode(),
                'vehicle_id' => $vehicle->id,
                'parking_area_id' => $area->id,
                'user_id' => $petugas->id,
                'check_in_at' => Carbon::now(),
                'status' => 'parkir',
            ]);

            return $ticket->load(['vehicle', 'parkingArea', 'user']);
        });
    }

    /**
     * Proses kendaraan KELUAR: hitung durasi, biaya, buat pembayaran.
     */
    public function checkOut(string $ticketCode, string $paymentMethod, User $petugas): ParkingTicket
    {
        return DB::transaction(function () use ($ticketCode, $paymentMethod, $petugas) {
            $ticket = ParkingTicket::with(['vehicle', 'parkingArea', 'payment'])
                ->where('ticket_code', strtoupper(trim($ticketCode)))
                ->first();

            if (!$ticket || !$ticket->isActive()) {
                throw new ParkingTicketNotFoundException($ticketCode);
            }

            $checkOutAt = Carbon::now();
            $durationMinutes = (int) $ticket->check_in_at->diffInMinutes($checkOutAt);

            if ($durationMinutes < 0) {
                throw new InvalidParkingTransactionException('Waktu keluar tidak boleh lebih awal dari waktu masuk.');
            }

            $rate = ParkingRate::findActiveForType($ticket->vehicle->vehicle_type);
            if (!$rate) {
                throw new InvalidParkingTransactionException(
                    "Tarif parkir untuk kendaraan {$ticket->vehicle->typeLabel()} belum dikonfigurasi."
                );
            }

            $totalFee = $this->feeCalculator->calculateFee($durationMinutes, $rate);

            $ticket->update([
                'check_out_at' => $checkOutAt,
                'duration_minutes' => $durationMinutes,
                'total_fee' => $totalFee,
                'status' => 'keluar',
            ]);

            Payment::create([
                'parking_ticket_id' => $ticket->id,
                'amount' => $totalFee,
                'payment_method' => $paymentMethod,
                'status' => 'lunas',
                'paid_at' => $checkOutAt,
                'received_by' => $petugas->id,
            ]);

            return $ticket->fresh(['vehicle', 'parkingArea', 'user', 'payment']);
        });
    }

    /**
     * Ambil area yang dipilih user, atau deteksi otomatis area terbaik.
     */
    private function resolveArea(?int $areaId, string $vehicleType): ParkingArea
    {
        if ($areaId) {
            $area = ParkingArea::find($areaId);
            if (!$area) {
                throw new InvalidParkingTransactionException('Area parkir yang dipilih tidak ditemukan.');
            }
            return $area;
        }

        $best = $this->capacityManager->findBestArea($vehicleType);
        if (!$best) {
            throw new InvalidParkingTransactionException(
                'Tidak ada area parkir tersedia untuk kendaraan ini saat ini.'
            );
        }

        return $best;
    }

    /**
     * Generate kode tiket unik: TKT-YYYYMMDD-XXXX (dengan retry anti-bentrok).
     */
    private function generateTicketCode(): string
    {
        for ($i = 0; $i < 10; $i++) {
            $code = 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
            if (!ParkingTicket::where('ticket_code', $code)->exists()) {
                return $code;
            }
        }

        throw new InvalidParkingTransactionException('Gagal membuat kode tiket unik. Coba lagi.');
    }

    /**
     * Cari tiket aktif milik kendaraan (untuk validasi & tampilan).
     */
    public function findActiveTicketFor(Vehicle $vehicle): ?ParkingTicket
    {
        return $vehicle->activeTicket;
    }
}
