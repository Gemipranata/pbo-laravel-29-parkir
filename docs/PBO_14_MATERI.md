# Panduan 14 Materi PBO — Sistem Manajemen Parkir

Dokumen ini menjelaskan bagaimana **14 materi Pemrograman Berorientasi Objek (PBO)**
diimplementasikan pada project Laravel ini. Setiap materi merujuk ke file dan kode
sumber yang **benar-benar digunakan** oleh aplikasi (bukan sekadar contoh).

---

## 1. Class dan Object (minimal 5 custom class)

Aplikasi memiliki **6 custom class** di luar bawaan Laravel:

| Class | Lokasi | Peran |
|---|---|---|
| `ParkingVehicle` | `app/Domain/Parking/ParkingVehicle.php` | Abstract parent semua kendaraan parkir |
| `TwoWheeler` | `app/Domain/Parking/TwoWheeler.php` | Kendaraan roda dua (motor) |
| `FourWheeler` | `app/Domain/Parking/FourWheeler.php` | Kendaraan roda empat (mobil) |
| `ParkingFeeCalculator` | `app/Domain/Parking/ParkingFeeCalculator.php` | Kalkulator biaya parkir (`final`) |
| `ParkingTransactionService` | `app/Services/ParkingTransactionService.php` | Service check-in/check-out |
| `ParkingCapacityManager` | `app/Services/ParkingCapacityManager.php` | Deteksi & validasi slot parkir |

Contoh pembuatan objek di service layer
(`app/Services/ParkingTransactionService.php:52`):

```php
$domainVehicle = ParkingVehicle::fromModel($vehicle);
$area = $this->resolveArea($areaId, $domainVehicle->getTariffCategory());
```

`fromModel()` (`ParkingVehicle.php:96`) membangun objek domain yang tepat
(`TwoWheeler`/`FourWheeler`) dari model Eloquent — objek custom class dipakai
langsung di alur bisnis, bukan hanya di test.

---

## 2. Property dan Method

`ParkingVehicle` memiliki properti berkapasitas dan method bisnis
(`app/Domain/Parking/ParkingVehicle.php`):

```php
private string $plateNumber;    // private — diakses lewat getter/setter
private string $vehicleType;
protected string $ownerName;    // protected — bisa diakses subclass

public function getPlateNumber(): string
public function setPlateNumber(string $plateNumber): self
public function getTariffCategory(): string      // abstract — di-override subclass
public function describe(): string               // abstract — di-override subclass
public function hasActiveTicket(Vehicle $vehicle): bool
public function toArray(): array
```

`ParkingCapacityManager` juga punya properti konstanta dan method seperti
`availableAreasFor()`, `findBestArea()`, `assertCanAccommodate()`,
`almostFullAreas()`, `overallOccupancy()` (`app/Services/ParkingCapacityManager.php`).

---

## 3. Constructor dan Destructor

```php
// app/Domain/Parking/ParkingVehicle.php:22-33
public function __construct(string $plateNumber, string $vehicleType, string $ownerName)
{
    $this->setPlateNumber($plateNumber);
    $this->setVehicleType($vehicleType);
    $this->setOwnerName($ownerName);
    $this->trackConstruct(static::class . "({$this->plateNumber})");
}

public function __destruct()
{
    $this->trackDestruct(static::class . "({$this->plateNumber})");
}
```

**Manfaat destructor di sini:** setiap objek kendaraan yang dibuat/dihancurkan
dicatat ke Laravel Log melalui trait `TracksLifecycle`, sehingga siklus hidup
objek (berapa instance aktif) dapat diaudit — relevan untuk debugging memory
dan memastikan objek domain tidak bocor.

`ParkingTransactionService` juga memakai constructor injection
(`app/Services/ParkingTransactionService.php:26-29`):

```php
public function __construct(
    private ParkingCapacityManager $capacityManager,
    private ParkingFeeCalculator $feeCalculator,
) {}
```

---

## 4. Encapsulation

Properti `ParkingVehicle` disembunyikan (`private`/`protected`) dan hanya bisa
diubah lewat setter yang **tervalidasi** (`ParkingVehicle.php:42-79`):

```php
public function setPlateNumber(string $plateNumber): self
{
    $plateNumber = strtoupper(trim($plateNumber));
    if ($plateNumber === '') {
        throw new InvalidArgumentException('Nomor polisi tidak boleh kosong.');
    }
    $this->plateNumber = $plateNumber;
    return $this; // mendukung method chaining
}
```

- `setVehicleType()` menolak tipe selain `motor`/`mobil`.
- `setOwnerName()` menolak nama kosong.
- Tidak ada properti `public` yang bisa diubah langsung dari luar.

Di `ParkingFeeCalculator` (`final class`), seluruh perilaku hanya lewat method
publik `calculateFee()`, `breakdown()`, `formattedTotal()` — tidak ada state
yang bisa dimanipulasi dari luar.

---

## 5. Inheritance

```
ParkingVehicle (abstract class)
    ├── TwoWheeler   extends ParkingVehicle
    └── FourWheeler  extends ParkingVehicle
```

- `app/Domain/Parking/ParkingVehicle.php:14` — `abstract class ParkingVehicle`
- `app/Domain/Parking/TwoWheeler.php:10` — `class TwoWheeler extends ParkingVehicle`
- `app/Domain/Parking/FourWheeler.php:10` — `class FourWheeler extends ParkingVehicle`

Subclass mewarisi constructor, getter/setter, `toArray()`, `fromModel()`,
dan trait `TracksLifecycle` dari parent — kode tidak diduplikasi.

Pemilihan subclass dilakukan polimorfik di `ParkingVehicle::fromModel()`
(`ParkingVehicle.php:96-101`).

---

## 6. Polymorphism

Method abstract `getTariffCategory()` dan `describe()` di-override berbeda
per subclass:

```php
// TwoWheeler.php:12-20
public function getTariffCategory(): string { return Vehicle::TYPE_MOTOR; }
public function describe(): string { return "Motor {$this->getPlateNumber()} ..."; }
public function estimatedSlotSize(): string { return 'kecil'; }

// FourWheeler.php:12-27
public function getTariffCategory(): string { return Vehicle::TYPE_MOBIL; }
public function describe(): string { return "Mobil {$this->getPlateNumber()} ..."; }
public function estimatedSlotSize(): string { return 'besar'; }
```

Di service layer, caller cukup memanggil `$domainVehicle->getTariffCategory()`
(`ParkingTransactionService.php:54,56`) tanpa tahu objeknya `TwoWheeler` atau
`FourWheeler` — perilaku berbeda otomatis dipilih sesuai tipe kendaraan,
dan tarif yang tepat (`motor` vs `mobil`) diterapkan.

---

## 7. Abstraction

`ParkingVehicle` adalah **abstract class** (`ParkingVehicle.php:14`) dengan dua
abstract method yang memaksa subclass mendefinisikan perilakunya sendiri:

```php
abstract public function getTariffCategory(): string;  // :86
abstract public function describe(): string;           // :91
```

Abstraksi dipakai untuk menyembunyikan detail implementasi tarif/deskripsi
per jenis kendaraan di balik kontrak yang jelas — caller (service) hanya
berinteraksi dengan "kendaraan parkir" secara umum.

---

## 8. Interface

`app/Interfaces/TariffCalculatorInterface.php:7`:

```php
interface TariffCalculatorInterface
{
    public function calculateFee(int $durationMinutes, ParkingRate $rate): float;
}
```

Diimplementasikan oleh `ParkingFeeCalculator`
(`app/Domain/Parking/ParkingFeeCalculator.php:14`):

```php
final class ParkingFeeCalculator implements TariffCalculatorInterface
```

Interface menjamin kontrak perhitungan biaya, sehingga `ParkingTransactionService`
dapat di-*type-hint* terhadap interface dan implementasi tarif bisa
ditukar/di-mock di test tanpa mengubah service.

---

## 9. Static, Final, dan Trait

**Final class** — `ParkingFeeCalculator` ditandai `final`
(`ParkingFeeCalculator.php:14`) agar logika perhitungan tarif tidak bisa
di-extend/diubah subclass (kalkulator bersifat tetap dan konsisten).

**Static method** — `ParkingVehicle::fromModel()` (`ParkingVehicle.php:96`)
dipanggil tanpa instansiasi objek.

**Static property + method** — trait `TracksLifecycle`
(`app/Traits/TracksLifecycle.php`) memakai `private static int $liveInstances`
dan `public static function liveInstanceCount()` untuk menghitung instance
objek yang sedang hidup.

**Trait** — dua trait dipakai di banyak class:

| Trait | Lokasi | Dipakai oleh |
|---|---|---|
| `TracksLifecycle` | `app/Traits/TracksLifecycle.php` | `ParkingVehicle` (via `use` di line 16), dipanggil di `__construct`/`__destruct` |
| `FormatsCurrency` | `app/Traits/FormatsCurrency.php` | `ParkingFeeCalculator` (line 16), dipakai di `formattedTotal()` |

Contoh penggunaan trait:

```php
// ParkingFeeCalculator.php:65-68
public function formattedTotal(int $durationMinutes, ParkingRate $rate): string
{
    return $this->formatRupiah($this->calculateFee($durationMinutes, $rate));
}
```

---

## 10. Exception Handling (Custom Exception)

4 custom exception di `app/Exceptions/`:

| Exception | File | Dilempar saat |
|---|---|---|
| `ParkingAreaFullException` | `ParkingAreaFullException.php` | Area parkir penuh (`ParkingCapacityManager.php:61`) |
| `VehicleAlreadyParkedException` | `VehicleAlreadyParkedException.php` | Kendaraan sudah punya tiket aktif (`ParkingTransactionService.php:48`) |
| `ParkingTicketNotFoundException` | `ParkingTicketNotFoundException.php` | Tiket tidak ditemukan/sudah keluar (`:82`) |
| `InvalidParkingTransactionException` | `InvalidParkingTransactionException.php` | Kendaraan belum terdaftar, tarif belum ada, area salah tipe, dll (`:40,89,94,129,136,156`) |

Ditangkap dengan `try-catch` di controller
(`app/Http/Controllers/TicketController.php`) dan diterjemahkan menjadi
pesan error yang ramah pengguna + redirect kembali. Contoh pesan yang
pernah terverifikasi:

- *"Kendaraan ... masih memiliki tiket parkir aktif (TKT-...)"*
- *"Area parkir '...' sudah penuh (kapasitas X kendaraan)."*
- *"Tidak ada area parkir tersedia untuk kendaraan ini saat ini."*

---

## 11. Relasi Objek dan Database

Objek domain terhubung ke database melalui model Eloquent:

```php
// ParkingVehicle.php:96 — factory statis dari model
public static function fromModel(Vehicle $vehicle): self
{
    return $vehicle->vehicle_type === Vehicle::TYPE_MOTOR
        ? new TwoWheeler(...)
        : new FourWheeler(...);
}
```

Relasi Eloquent yang dipakai di service:

- `Vehicle` → `hasMany(ParkingTicket)` + `activeTicket()` (cek tiket ganda)
- `ParkingTicket` → `belongsTo(Vehicle)`, `belongsTo(ParkingArea)`,
  `belongsTo(User)`, `hasOne(Payment)`
- `ParkingArea` → `hasMany(ParkingTicket)`, method `occupiedSlots()`,
  `availableSlots()`, `isFull()`, `isAlmostFull()`
- `Payment` → `belongsTo(ParkingTicket)`
- `ParkingRate::findActiveForType()` — lookup tarif aktif per jenis kendaraan

Semua relasi diverifikasi lewat `php artisan tinker` dan feature test.

---

## 12. MVC dan Service Layer

Arsitektur berlapis yang dipakai:

```
Routes (routes/web.php)
   ↓
Controllers (app/Http/Controllers/*Controller.php)
   ↓  — hanya validasi input & response view/redirect
Services (app/Services/ParkingTransactionService, ParkingCapacityManager)
   ↓  — seluruh logika bisnis parkir + DB::transaction
Domain (app/Domain/Parking/*, app/Interfaces/*, app/Traits/*, app/Exceptions/*)
   ↓
Models (app/Models/* — Eloquent + relasi)
   ↓
Views (resources/views/*.blade.php — Bootstrap 5, bahasa Indonesia)
```

Contoh alur check-in:

- `routes/web.php` → `Route::post('/transaksi', [TicketController::class, 'store'])`
- `TicketController@store` → validasi request → panggil
  `ParkingTransactionService::checkIn()` → `try-catch` exception → redirect
- `ParkingTransactionService::checkIn()` → `DB::transaction()` → validasi
  domain → `ParkingCapacityManager` → buat `ParkingTicket`

Controller **tidak** berisi logika bisnis — semua di service/domain.

---

## 13. Testing (PHPUnit)

| File | Cakupan |
|---|---|
| `tests/Unit/ParkingVehicleTest.php` | Constructor, setter validasi, `fromModel()`, `describe()`, `toArray()`, lifecycle counter |
| `tests/Unit/ParkingFeeCalculatorTest.php` | Perhitungan dasar, per-jam, lembur, breakdown, format Rupiah |
| `tests/Feature/ParkingTransactionTest.php` | Check-in, tiket ganda ditolak, area penuh ditolak, deteksi area otomatis, check-out + biaya + payment |
| `tests/Feature/AuthTest.php` | Login, logout, hak akses role admin/petugas |

Hasil: **`php artisan test` → 29 test, 0 gagal** (PHP 8.5.13).

Contoh test pemakaian domain object:

```php
$vehicle = new TwoWheeler('B 1234 ABC', 'motor', 'Budi');
$this->assertSame('motor', $vehicle->getTariffCategory());
```

---

## 14. Publikasi

| Kebutuhan | Status |
|---|---|
| Repository GitHub | `github.com/Gemipranata/pbo-laravel-29-parkir`, branch `main` |
| Riwayat commit bertahap | 12+ commit: initial → database → OOP → service → views → tests → docs → fix |
| README.md | Identitas, fitur, database, instalasi XAMPP14, pemetaan 14 materi |
| Screenshot | `docs/screenshots/` — 8 PNG (login, dashboard admin/petugas, kendaraan, area, transaksi, riwayat, laporan) |
| Naskah video demo | `docs/video-script.md` — presentasi 15–20 menit |
| Dokumen ini | `docs/PBO_14_MATERI.md` |

---

## Ringkasan Pemetaan

| # | Materi | File Kunci |
|---|---|---|
| 1 | Class & Object | `Domain/Parking/*`, `Services/*` |
| 2 | Property & Method | `ParkingVehicle.php` |
| 3 | Constructor & Destructor | `ParkingVehicle.php:22,30` |
| 4 | Encapsulation | `ParkingVehicle.php:37-79` |
| 5 | Inheritance | `TwoWheeler`, `FourWheeler` extends `ParkingVehicle` |
| 6 | Polymorphism | override `getTariffCategory()`, `describe()` |
| 7 | Abstraction | `abstract class ParkingVehicle` + abstract methods |
| 8 | Interface | `TariffCalculatorInterface` ← `ParkingFeeCalculator` |
| 9 | Static, Final, Trait | `final` calculator, `fromModel()`, `TracksLifecycle`, `FormatsCurrency` |
| 10 | Exception Handling | 4 custom exception + try-catch di controller |
| 11 | Relasi Objek & Database | `fromModel()` + relasi Eloquent |
| 12 | MVC & Service Layer | routes → controllers → services → domain → models → views |
| 13 | Testing | 29 test PHPUnit PASS |
| 14 | Publikasi | GitHub, README, screenshot, video script, commit history |
