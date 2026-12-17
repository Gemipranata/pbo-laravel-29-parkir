<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'vehicle_id',
        'parking_area_id',
        'user_id',
        'check_in_at',
        'check_out_at',
        'duration_minutes',
        'total_fee',
        'status',
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'total_fee' => 'decimal:2',
        'duration_minutes' => 'integer',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function parkingArea()
    {
        return $this->belongsTo(ParkingArea::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'parkir';
    }

    public function isPaid(): bool
    {
        return $this->payment !== null;
    }

    public function durationInHours(): float
    {
        if (!$this->check_out_at) {
            return 0;
        }

        return round($this->duration_minutes / 60, 2);
    }
}
