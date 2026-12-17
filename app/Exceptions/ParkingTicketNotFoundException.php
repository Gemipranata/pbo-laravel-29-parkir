<?php

namespace App\Exceptions;

use RuntimeException;

class ParkingTicketNotFoundException extends RuntimeException
{
    public function __construct(string $identifier)
    {
        parent::__construct("Tiket parkir '{$identifier}' tidak ditemukan atau sudah tidak aktif.");
    }
}
