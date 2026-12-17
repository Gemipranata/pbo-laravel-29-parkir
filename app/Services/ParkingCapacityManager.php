<?php

namespace App\Services;

use App\Exceptions\InvalidParkingTransactionException;
use App\Exceptions\ParkingAreaFullException;
use App\Models\ParkingArea;
use Illuminate\Support\Collection;

/**
 * Mengelola kapasitas dan deteksi slot parkir yang tersedia.
 */
class ParkingCapacityManager
{
    /**
     * Ambang peringatan area hampir penuh (persen).
     */
    public const ALMOST_FULL_THRESHOLD = 80;

    /**
     * Daftar area aktif yang masih menerima kendaraan bertipe tertentu
     * dan belum penuh, diurutkan dari slot terbanyak.
     */
    public function availableAreasFor(string $vehicleType): Collection
    {
        return ParkingArea::where('status', 'aktif')
            ->where(function ($q) use ($vehicleType) {
                $q->where('vehicle_type', 'semua')->orWhere('vehicle_type', $vehicleType);
            })
            ->get()
            ->filter(fn (ParkingArea $area) => $area->availableSlots() > 0)
            ->sortByDesc(fn (ParkingArea $area) => $area->availableSlots())
            ->values();
    }

    /**
     * Area dengan slot terbanyak untuk kendaraan tersebut (deteksi slot otomatis).
     */
    public function findBestArea(string $vehicleType): ?ParkingArea
    {
        return $this->availableAreasFor($vehicleType)->first();
    }

    /**
     * Pastikan area masih bisa menampung satu kendaraan.
     * Melempar ParkingAreaFullException bila penuh atau nonaktif.
     */
    public function assertCanAccommodate(ParkingArea $area, string $vehicleType): void
    {
        if (!$area->isActive()) {
            throw new InvalidParkingTransactionException("Area parkir '{$area->name}' sedang tidak aktif.");
        }

        if (!$area->acceptsVehicleType($vehicleType)) {
            throw new InvalidParkingTransactionException(
                "Area '{$area->name}' tidak diperuntukkan untuk kendaraan bertipe {$vehicleType}."
            );
        }

        if ($area->isFull()) {
            throw new ParkingAreaFullException($area->name, $area->capacity);
        }
    }

    /**
     * Area aktif yang hampir penuh untuk keperluan peringatan dashboard.
     */
    public function almostFullAreas(): Collection
    {
        return ParkingArea::where('status', 'aktif')->get()
            ->filter(fn (ParkingArea $area) => $area->isAlmostFull(self::ALMOST_FULL_THRESHOLD))
            ->values();
    }

    /**
     * Total kapasitas dan total terisi seluruh area aktif.
     */
    public function overallOccupancy(): array
    {
        $areas = ParkingArea::where('status', 'aktif')->get();

        $capacity = $areas->sum('capacity');
        $occupied = $areas->sum(fn (ParkingArea $a) => $a->occupiedSlots());

        return [
            'capacity' => $capacity,
            'occupied' => $occupied,
            'available' => max(0, $capacity - $occupied),
            'percentage' => $capacity > 0 ? round($occupied / $capacity * 100, 1) : 0,
        ];
    }
}
