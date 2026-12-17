<?php

namespace App\Domain\Parking;

use App\Models\Vehicle;

/**
 * Kendaraan roda empat (mobil).
 */
class FourWheeler extends ParkingVehicle
{
    public function getTariffCategory(): string
    {
        return Vehicle::TYPE_MOBIL;
    }

    public function describe(): string
    {
        return "Mobil {$this->getPlateNumber()} - {$this->getOwnerName()}";
    }

    /**
     * Mobil membutuhkan slot lebih besar.
     */
    public function estimatedSlotSize(): string
    {
        return 'besar';
    }
}
