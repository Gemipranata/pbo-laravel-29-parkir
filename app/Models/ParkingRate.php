<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_type',
        'base_fee',
        'per_hour_fee',
        'max_hours',
        'overtime_fee',
        'is_active',
    ];

    protected $casts = [
        'base_fee' => 'decimal:2',
        'per_hour_fee' => 'decimal:2',
        'overtime_fee' => 'decimal:2',
        'is_active' => 'boolean',
        'max_hours' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForType($query, string $vehicleType)
    {
        return $query->where('vehicle_type', $vehicleType);
    }

    public static function findActiveForType(string $vehicleType): ?self
    {
        return static::active()->forType($vehicleType)->latest()->first();
    }
}
