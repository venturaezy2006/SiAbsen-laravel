# SiAbsen Laravel

Implementasi Laravel + MySQL untuk sistem absensi QR dan SPP sekolah.

## Setup
```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Pastikan database MySQL `siabsen_laravel` sudah dibuat.

## Demo Accounts
- Admin: `admin@siabsen.sch.id` / `admin123`
- Guru: `guru@siabsen.sch.id` / `guru123`
- Siswa: `2024001` / `2008-04-15`

## Features
- Staff login dan portal siswa
- Dashboard
- CRUD kelas dan siswa
- Scan absensi QR
- Laporan absensi CSV
- Tagihan dan pembayaran SPP
