<?php

namespace App\Exceptions;

use RuntimeException;

class VehicleAlreadyParkedException extends RuntimeException
{
    public function __construct(string $plateNumber, string $ticketCode)
    {
        parent::__construct("Kendaraan {$plateNumber} masih memiliki tiket parkir aktif ({$ticketCode}). Selesaikan transaksi keluar terlebih dahulu.");
    }
}
