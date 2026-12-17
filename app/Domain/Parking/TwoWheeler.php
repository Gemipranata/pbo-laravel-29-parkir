<?php

namespace App\Domain\Parking;

use App\Models\Vehicle;

/**
 * Kendaraan roda dua (motor).
 */
class TwoWheeler extends ParkingVehicle
{
    public function getTariffCategory(): string
    {
        return Vehicle::TYPE_MOTOR;
    }

    public function describe(): string
    {
        return "Motor {$this->getPlateNumber()} - {$this->getOwnerName()}";
    }

    /**
     * Motor biasanya lebih kecil dan lebih murah per jam.
     */
    public function estimatedSlotSize(): string
    {
        return 'kecil';
    }
}
