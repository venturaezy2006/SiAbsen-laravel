# AGENTS.md

## Project Direction
Project ini sedang dimigrasikan dari PHP native ke Laravel + MySQL. Implementasi Laravel berada di `laravel_tmp/`.

## Laravel Stack
- PHP 8.2
- Laravel 12
- MySQL database: `siabsen_laravel`
- Blade views dengan Tailwind CDN
- Custom auth: staff memakai tabel `users`, siswa memakai `nis` + `tanggal_lahir`

## Run Laravel App
```bash
cd laravel_tmp
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Default URL: `http://localhost:8000`

Demo login:
- Admin: `admin@siabsen.sch.id` / `admin123`
- Guru: `guru@siabsen.sch.id` / `guru123`
- Siswa: `2024001` / `2008-04-15`

## Main Features
- Login guru/admin dan portal siswa
- Dashboard statistik
- CRUD kelas dan siswa
- Scan absensi QR berbasis NIS
- Laporan absensi dan export CSV
- Manajemen tagihan SPP
- Portal siswa untuk riwayat absensi, QR, dan pembayaran simulasi

## Sensitive Areas
- Jangan ubah nama tabel/model tanpa menyesuaikan migration, route model binding, dan controller.
- Aksi hapus/bayar sudah memakai POST/DELETE dengan CSRF.
- `laravel_tmp/vendor` sempat parsial karena Composer timeout; jalankan `composer install` sampai selesai sebelum `artisan`.
- Folder PHP native lama sudah dihapus; arsipnya tersimpan di `php_native_backup.tar.gz` (root project) bila perlu referensi.
