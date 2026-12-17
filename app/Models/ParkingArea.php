<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'vehicle_type',
        'capacity',
        'status',
    ];

    public function parkingTickets()
    {
        return $this->hasMany(ParkingTicket::class);
    }

    public function activeTickets()
    {
        return $this->parkingTickets()->where('status', 'parkir');
    }

    public function occupiedSlots(): int
    {
        return $this->activeTickets()->count();
    }

    public function availableSlots(): int
    {
        return max(0, $this->capacity - $this->occupiedSlots());
    }

    public function isFull(): bool
    {
        return $this->availableSlots() <= 0;
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    public function occupancyPercentage(): float
    {
        if ($this->capacity <= 0) {
            return 0;
        }

        return round($this->occupiedSlots() / $this->capacity * 100, 1);
    }

    public function acceptsVehicleType(string $vehicleType): bool
    {
        return $this->vehicle_type === 'semua' || $this->vehicle_type === $vehicleType;
    }

    public function isAlmostFull(int $threshold = 80): bool
    {
        return !$this->isFull() && $this->occupancyPercentage() >= $threshold;
    }
}
