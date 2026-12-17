# Sistem Manajemen Parkir

Aplikasi website **Sistem Manajemen Parkir** yang dibangun dengan Laravel untuk mengelola aktivitas parkir kendaraan — meliputi pencatatan kendaraan masuk/keluar, perhitungan tarif otomatis, manajemen area parkir, pembayaran, dan laporan.

- **Mahasiswa:** GEMIPRANATA
- **NPM:** `................` *(isi sendiri)*
- **Kelas:** `................` *(isi sendiri)*
- **Tema Tugas Besar PBO:** 29
- **Framework:** Laravel 9.52 (PHP 8.0)
- **Database:** MySQL (`db_pbo_parkir`)
- **Frontend:** Blade + Bootstrap 5 + JavaScript

## Fitur Utama

### Admin
- Dashboard statistik: kendaraan hari ini, sedang parkir, kendaraan keluar, pendapatan, kapasitas, grafik pendapatan 7 hari.
- CRUD Kendaraan, Area Parkir, dan Tarif Parkir.
- Laporan harian / mingguan / bulanan / rentang tanggal, pencarian nomor polisi, dan cetak laporan.

### Petugas
- Catat kendaraan masuk (tiket parkir otomatis).
- Proses kendaraan keluar + pembayaran (tunai/QRIS/transfer).
- Lihat kendaraan yang sedang parkir dan riwayat transaksi.

### Smart Parking Management
- Deteksi slot tersedia otomatis (area dengan slot terbanyak).
- Penolakan kendaraan masuk jika area penuh atau tipe kendaraan tidak sesuai.
- Pencegahan satu kendaraan memiliki dua tiket aktif.
- Kode tiket unik `TKT-YYYYMMDD-XXXX`.
- Perhitungan durasi & biaya otomatis (tarif dasar + per jam + lembur).
- Peringatan area hampir penuh (>= 80%) di dashboard & halaman tiket.

## Struktur Database

| Tabel | Keterangan |
|---|---|
| `users` | Akun login, kolom `role` (`admin`/`petugas`) |
| `vehicles` | Data kendaraan (nopol, jenis, pemilik) |
| `parking_areas` | Area parkir + kapasitas + tipe kendaraan + status |
| `parking_rates` | Tarif per jenis kendaraan (dasar, per jam, batas waktu, lembur) |
| `parking_tickets` | Tiket parkir (kode unik, check-in/out, durasi, biaya) |
| `payments` | Pembayaran tiket (metode, jumlah, status, penerima) |

### Relasi
- `User` hasMany `Vehicle` (created_by), hasMany `ParkingTicket`, hasMany `Payment` (received_by)
- `Vehicle` hasMany `ParkingTicket`, hasOne `ParkingTicket` aktif
- `ParkingArea` hasMany `ParkingTicket`
- `ParkingTicket` belongsTo `Vehicle`, `ParkingArea`, `User`; hasOne `Payment`
- `Payment` belongsTo `ParkingTicket` (1-1)

## Pemetaan 14 Materi PBO

| # | Materi | Implementasi |
|---|---|---|
| 1 | Class & Object | `App\Domain\Parking\ParkingVehicle` (abstract), `TwoWheeler`, `FourWheeler`, `ParkingFeeCalculator`, `App\Services\ParkingTransactionService`, `ParkingCapacityManager` |
| 2 | Property & Method | Property `plateNumber`, `ownerName`, `vehicleType` + method `getTariffCategory()`, `describe()`, `estimatedSlotSize()` dll. |
| 3 | Constructor & Destructor | `__construct()` validasi di `ParkingVehicle`; `__destruct()` + trait `TracksLifecycle` untuk logging siklus hidup objek |
| 4 | Encapsulation | Property `private`/`protected` + getter/setter dengan validasi (`setPlateNumber`, `setOwnerName`, dll.) |
| 5 | Inheritance | `ParkingVehicle` (abstract) → `TwoWheeler`, `FourWheeler` |
| 6 | Polymorphism | Override `getTariffCategory()`, `describe()`, `estimatedSlotSize()` di tiap subclass |
| 7 | Abstraction | `ParkingVehicle` abstract dengan abstract method `getTariffCategory()` & `describe()` |
| 8 | Interface | `App\Interfaces\TariffCalculatorInterface` diimplementasikan `ParkingFeeCalculator` |
| 9 | Static, Final, Trait | Trait `FormatsCurrency` & `TracksLifecycle`; method static `ParkingVehicle::fromModel()`, `ParkingRate::findActiveForType()` |
| 10 | Exception Handling | `ParkingAreaFullException`, `VehicleAlreadyParkedException`, `ParkingTicketNotFoundException`, `InvalidParkingTransactionException` + try-catch di controller |
| 11 | Relasi Objek & Database | Custom domain object ↔ Eloquent via `ParkingVehicle::fromModel()`; relasi model lengkap |
| 12 | MVC & Service Layer | routes → controllers → `ParkingTransactionService`/`ParkingCapacityManager` → domain classes → models → views |
| 13 | Testing | `tests/Unit` (fee calculator, vehicle) & `tests/Feature` (transaksi parkir, auth/role) — 29 test |
| 14 | Publikasi | Repo GitHub `pbo-laravel-29-parkir`, README ini, commit bertahap |

## Struktur Folder Kustom

```
app/
├── Domain/Parking/
│   ├── ParkingVehicle.php      (abstract parent)
│   ├── TwoWheeler.php
│   ├── FourWheeler.php
│   └── ParkingFeeCalculator.php
├── Interfaces/TariffCalculatorInterface.php
├── Services/
│   ├── ParkingTransactionService.php
│   └── ParkingCapacityManager.php
├── Traits/
│   ├── FormatsCurrency.php
│   └── TracksLifecycle.php
├── Exceptions/
│   ├── ParkingAreaFullException.php
│   ├── VehicleAlreadyParkedException.php
│   ├── ParkingTicketNotFoundException.php
│   └── InvalidParkingTransactionException.php
└── Http/Middleware/EnsureRole.php
```

## Instalasi

```bash
# 1. Clone repository
git clone https://github.com/<username>/pbo-laravel-29-parkir.git
cd pbo-laravel-29-parkir

# 2. Install dependencies
composer install

# 3. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 4. Sesuaikan .env untuk database MySQL
#    DB_DATABASE=db_pbo_parkir
#    DB_USERNAME=root
#    DB_PASSWORD=(password mysql anda)

# 5. Migration & seeder
php artisan migrate --seed

# 6. Jalankan aplikasi
php artisan serve
```

Aplikasi tersedia di `http://127.0.0.1:8000`

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@parkir.test` | `password` |
| Petugas | `petugas@parkir.test` | `password` |

## Testing

```bash
php artisan test
```

## Screenshot

*(lampirkan screenshot dashboard, form check-in, dan laporan di folder `docs/` atau di README bagian ini)*

## Link

- **Repository:** https://github.com/GEMIPRANATA/pbo-laravel-29-parkir *(sesuaikan username)*
- **Video Demo:** *(isi link YouTube setelah diunggah)*
