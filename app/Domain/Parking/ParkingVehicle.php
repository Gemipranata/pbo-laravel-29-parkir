<?php

namespace App\Domain\Parking;

use App\Models\ParkingTicket;
use App\Models\Vehicle;
use App\Traits\TracksLifecycle;
use InvalidArgumentException;

/**
 * Abstract class untuk semua jenis kendaraan yang parkir.
 * Menjadi parent dari TwoWheeler dan FourWheeler (inheritance).
 */
abstract class ParkingVehicle
{
    use TracksLifecycle;

    private string $plateNumber;
    private string $vehicleType;
    protected string $ownerName;

    public function __construct(string $plateNumber, string $vehicleType, string $ownerName)
    {
        $this->setPlateNumber($plateNumber);
        $this->setVehicleType($vehicleType);
        $this->setOwnerName($ownerName);
        $this->trackConstruct(static::class . "({$this->plateNumber})");
    }

    public function __destruct()
    {
        $this->trackDestruct(static::class . "({$this->plateNumber})");
    }

    // ---------- ENCAPSULATION: getter & setter dengan validasi ----------

    public function getPlateNumber(): string
    {
        return $this->plateNumber;
    }

    public function setPlateNumber(string $plateNumber): self
    {
        $plateNumber = strtoupper(trim($plateNumber));
        if ($plateNumber === '') {
            throw new InvalidArgumentException('Nomor polisi tidak boleh kosong.');
        }
        $this->plateNumber = $plateNumber;
        return $this;
    }

    public function getVehicleType(): string
    {
        return $this->vehicleType;
    }

    public function setVehicleType(string $vehicleType): self
    {
        if (!in_array($vehicleType, [Vehicle::TYPE_MOTOR, Vehicle::TYPE_MOBIL], true)) {
            throw new InvalidArgumentException("Jenis kendaraan '{$vehicleType}' tidak valid.");
        }
        $this->vehicleType = $vehicleType;
        return $this;
    }

    public function getOwnerName(): string
    {
        return $this->ownerName;
    }

    public function setOwnerName(string $ownerName): self
    {
        $ownerName = trim($ownerName);
        if ($ownerName === '') {
            throw new InvalidArgumentException('Nama pemilik tidak boleh kosong.');
        }
        $this->ownerName = $ownerName;
        return $this;
    }

    // ---------- ABSTRACT METHOD (ABSTRACTION + POLYMORPHISM) ----------

    /**
     * Kategori tarif yang dipakai untuk mencari ParkingRate.
     */
    abstract public function getTariffCategory(): string;

    /**
     * Deskripsi karakteristik kendaraan (di-override tiap subclass).
     */
    abstract public function describe(): string;

    /**
     * Bangun objek domain dari model Eloquent (integrasi dengan relasi DB).
     */
    public static function fromModel(Vehicle $vehicle): self
    {
        return $vehicle->vehicle_type === Vehicle::TYPE_MOTOR
            ? new TwoWheeler($vehicle->plate_number, $vehicle->vehicle_type, $vehicle->owner_name)
            : new FourWheeler($vehicle->plate_number, $vehicle->vehicle_type, $vehicle->owner_name);
    }

    /**
     * Apakah kendaraan ini masih punya tiket parkir aktif?
     */
    public function hasActiveTicket(Vehicle $vehicle): bool
    {
        return $vehicle->isParked();
    }

    public function toArray(): array
    {
        return [
            'plate_number' => $this->plateNumber,
            'vehicle_type' => $this->vehicleType,
            'owner_name' => $this->ownerName,
            'tariff_category' => $this->getTariffCategory(),
        ];
    }
}
