<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParkingAreaController;
use App\Http\Controllers\ParkingRateController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::redirect('/home', '/dashboard');

    // Transaksi parkir - admin & petugas
    Route::get('/tiket', [TicketController::class, 'active'])->name('tickets.active');
    Route::get('/tiket/masuk', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tiket/masuk', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tiket/riwayat', [TicketController::class, 'history'])->name('tickets.history');
    Route::get('/tiket/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tiket/{ticket}/keluar', [TicketController::class, 'checkout'])->name('tickets.checkout');

    // Kendaraan - lihat & tambah semua role, ubah/hapus hanya admin
    Route::get('/kendaraan', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/kendaraan/tambah', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/kendaraan', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::middleware('role:admin')->group(function () {
        Route::get('/kendaraan/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
        Route::get('/kendaraan/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
        Route::put('/kendaraan/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
        Route::delete('/kendaraan/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    });
    Route::get('/kendaraan/{vehicle}/lihat', [VehicleController::class, 'show'])->name('vehicles.view');

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('area', ParkingAreaController::class)->except('show');
        Route::resource('tarif', ParkingRateController::class)->except('show')->parameters(['tarif' => 'rate']);
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/cetak', [ReportController::class, 'print'])->name('reports.print');
    });
});
