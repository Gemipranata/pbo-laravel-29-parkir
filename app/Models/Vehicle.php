<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    public const TYPE_MOTOR = 'motor';
    public const TYPE_MOBIL = 'mobil';

    protected $fillable = [
        'plate_number',
        'vehicle_type',
        'owner_name',
        'created_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function parkingTickets()
    {
        return $this->hasMany(ParkingTicket::class);
    }

    public function activeTicket()
    {
        return $this->hasOne(ParkingTicket::class)->where('status', 'parkir');
    }

    public function isParked(): bool
    {
        return $this->parkingTickets()->where('status', 'parkir')->exists();
    }

    public function typeLabel(): string
    {
        return $this->vehicle_type === self::TYPE_MOTOR ? 'Motor' : 'Mobil';
    }
}
