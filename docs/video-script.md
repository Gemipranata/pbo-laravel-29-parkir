# Naskah Presentasi Video Demo — Sistem Manajemen Parkir (Tema 29)

**Durasi target:** 15–20 menit
**Pembawa:** GEMIPRANATA
**Format:** Screen recording aplikasi + narasi (presenter optional)

---

## Bab 1 — Pembukaan (±1,5 menit)

> "Selamat pagi/siang, saya GEMIPRANATA dari kelas [KELAS]. Hari ini saya akan mempresentasikan Tugas Besar Praktikum Pemrograman Berorientasi Objek dengan tema nomor 29: **Sistem Manajemen Parkir** yang dibangun menggunakan framework Laravel dan database MySQL."

- Tampilkan halaman login.
- Sebutkan tujuan aplikasi: mengelola kendaraan masuk, tarif, pembayaran, dan laporan parkir secara otomatis.

## Bab 2 — Login & Role (±2 menit)

- Login sebagai **admin@parkir.test** → jelaskan dashboard admin.
- Logout, login sebagai **petugas@parkir.test** → tunjukkan perbedaan menu (petugas tidak melihat menu admin).
- Jelaskan: password di-hash, middleware `auth` dan `role:admin` membatasi akses.

## Bab 3 — Dashboard (±2 menit)

- Tunjukkan 4 kartu statistik: kendaraan hari ini, sedang parkir, kendaraan keluar, pendapatan hari ini.
- Grafik pendapatan 7 hari (Chart.js).
- Progress bar kapasitas parkir keseluruhan.
- Peringatan area hampir penuh.
- Aktivitas parkir terbaru.

## Bab 4 — Manajemen Master Data (±3 menit)

- **Kendaraan:** tambah kendaraan baru (nopol, jenis motor/mobil, pemilik), edit, hapus, pencarian & filter.
- **Area Parkir:** tambah area dengan kapasitas, tipe kendaraan (motor/mobil/semua), status aktif/nonaktif. Tunjukkan kolom slot tersedia dan progress okupansi.
- **Tarif:** tambah tarif motor & mobil — biaya dasar, per jam, batas waktu, tarif lembur. Jelaskan tarif lama otomatis nonaktif.

## Bab 5 — Smart Parking Management (±4 menit) — INTI PRESENTASI

- Buka menu **Tiket Parkir → Catat Kendaraan Masuk**.
- Masukkan nomor polisi → sistem menampilkan estimasi area yang tersedia.
- Pilih "Deteksi otomatis" → jelaskan sistem memilih area dengan slot terbanyak.
- Submit → tampilkan **kode tiket unik** TKT-20261217-XXXX.
- Coba input kendaraan yang sama lagi → sistem **menolak** dengan pesan tiket aktif.
- Buka detail tiket → tunjukkan **estimasi biaya berjalan** (biaya dasar + per jam).
- Proses **Keluar** → pilih metode pembayaran (tunai/QRIS/transfer) → sistem menghitung durasi & total biaya otomatis, membuat pembayaran lunas.
- Jelaskan aturan bisnis: area penuh ditolak, satu kendaraan satu tiket aktif, slot area diperbarui otomatis.

## Bab 6 — Laporan (±2 menit)

- Login admin → menu Laporan.
- Filter periode: harian / mingguan / bulanan / rentang tanggal.
- Pencarian berdasarkan nomor polisi.
- Kartu ringkasan: total tiket, kendaraan keluar, sedang parkir, total pendapatan.
- Tombol **Cetak Laporan** → tampilkan versi print yang rapi.

## Bab 7 — Pembahasan Teknis OOP (±3 menit)

Bahasa yang harus disebutkan (lihat `app/`):

- **Class & Object:** `ParkingVehicle`, `TwoWheeler`, `FourWheeler`, `ParkingFeeCalculator`, `ParkingTransactionService`, `ParkingCapacityManager`.
- **Constructor/Destructor:** `__construct` validasi properti; `__destruct` + trait `TracksLifecycle` untuk lifecycle logging.
- **Encapsulation:** properti private/protected + getter/setter tervalidasi.
- **Inheritance:** abstract `ParkingVehicle` → `TwoWheeler` & `FourWheeler`.
- **Polymorphism:** method `getTariffCategory()`, `describe()`, `estimatedSlotSize()` di-override tiap subclass.
- **Abstraction:** abstract method `getTariffCategory()` & `describe()`.
- **Interface:** `TariffCalculatorInterface` → `ParkingFeeCalculator::calculateFee()`.
- **Static/Final/Trait:** method static `fromModel()`, class `final` `ParkingFeeCalculator`, trait `FormatsCurrency` & `TracksLifecycle`.
- **Exception Handling:** `ParkingAreaFullException`, `VehicleAlreadyParkedException`, `ParkingTicketNotFoundException`, `InvalidParkingTransactionException` + try-catch di controller.
- **Service Layer:** Controller → `ParkingTransactionService` → domain classes → Eloquent models.

## Bab 8 — Testing & Penutup (±2 menit)

- Jalankan `php artisan test` → tunjukkan **29 test PASS** (unit: fee calculator, vehicle; feature: transaksi parkir, auth & hak akses).
- Tunjukkan struktur database (6 tabel, foreign key, relasi Eloquent).
- README, repository GitHub, commit history.
- Penutup: "Demikian presentasi saya. Terima kasih, wassalamualaikum warahmatullahi wabarakatuh."

---

## Tips Recording

1. Siapkan data demo: minimal 1 kendaraan check-in aktif agar halaman "Sedang Parkir" dan estimasi biaya terlihat.
2. Naikkan zoom browser 110–125% agar teks terbaca di video.
3. Rekam resolusi 1920×1080, format MP4.
4. Bagian OOP bisa direkam terpisah (screen recording IDE) lalu digabung.
