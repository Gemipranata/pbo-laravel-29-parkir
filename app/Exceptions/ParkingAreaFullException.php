<?php

namespace App\Exceptions;

use RuntimeException;

class ParkingAreaFullException extends RuntimeException
{
    public function __construct(string $areaName, int $capacity)
    {
        parent::__construct("Area parkir '{$areaName}' sudah penuh (kapasitas {$capacity} kendaraan).");
    }
}
