<?php

namespace Database\Seeders;

use App\Models\ParkingArea;
use App\Models\ParkingRate;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Akun demo
        User::updateOrCreate(
            ['email' => 'admin@parkir.test'],
            ['name' => 'Administrator', 'password' => Hash::make('password'), 'role' => 'admin']
        );
        User::updateOrCreate(
            ['email' => 'petugas@parkir.test'],
            ['name' => 'Petugas Parkir', 'password' => Hash::make('password'), 'role' => 'petugas']
        );

        // Area parkir
        $areas = [
            ['name' => 'Area Parkir A', 'description' => 'Area utama dekat gerbang', 'vehicle_type' => 'semua', 'capacity' => 20, 'status' => 'aktif'],
            ['name' => 'Area Parkir B', 'description' => 'Area dalam, dekat lobby', 'vehicle_type' => 'mobil', 'capacity' => 15, 'status' => 'aktif'],
            ['name' => 'Area Motor', 'description' => 'Khusus motor dekat pintu', 'vehicle_type' => 'motor', 'capacity' => 30, 'status' => 'aktif'],
            ['name' => 'Area Parkir C', 'description' => 'Area cadangan', 'vehicle_type' => 'semua', 'capacity' => 10, 'status' => 'nonaktif'],
        ];
        foreach ($areas as $a) {
            ParkingArea::updateOrCreate(['name' => $a['name']], $a);
        }

        // Tarif parkir
        ParkingRate::updateOrCreate(
            ['vehicle_type' => 'motor'],
            ['base_fee' => 2000, 'per_hour_fee' => 1000, 'max_hours' => 12, 'overtime_fee' => 2000, 'is_active' => true]
        );
        ParkingRate::updateOrCreate(
            ['vehicle_type' => 'mobil'],
            ['base_fee' => 5000, 'per_hour_fee' => 3000, 'max_hours' => 8, 'overtime_fee' => 5000, 'is_active' => true]
        );

        // Kendaraan contoh
        $admin = User::where('email', 'admin@parkir.test')->first();
        $vehicles = [
            ['plate_number' => 'B 1234 ABC', 'vehicle_type' => 'mobil', 'owner_name' => 'Budi Santoso'],
            ['plate_number' => 'B 5678 DEF', 'vehicle_type' => 'mobil', 'owner_name' => 'Siti Rahma'],
            ['plate_number' => 'D 9999 XYZ', 'vehicle_type' => 'motor', 'owner_name' => 'Agus Wijaya'],
            ['plate_number' => 'B 2222 QWE', 'vehicle_type' => 'mobil', 'owner_name' => 'Dewi Lestari'],
            ['plate_number' => 'L 5555 RTY', 'vehicle_type' => 'motor', 'owner_name' => 'Rizky Pratama'],
        ];
        foreach ($vehicles as $v) {
            Vehicle::updateOrCreate(['plate_number' => $v['plate_number']], $v + ['created_by' => $admin->id]);
        }
    }
}
