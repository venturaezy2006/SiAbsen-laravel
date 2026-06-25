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
- CRUD kelas dan siswa (termasuk upload foto siswa)
- Manajemen akun guru oleh admin (tambah/edit/hapus guru)
- Scan absensi QR berbasis NIS
- Laporan absensi dan export CSV
- Manajemen tagihan SPP
- Portal siswa untuk riwayat absensi, QR, dan pembayaran simulasi

## Peran & Akses
- `role` user: `admin` atau `guru` (kolom `users.role`).
- Admin: akses penuh (Siswa, Kelas, Guru, Mapel, Absensi, Scan, SPP).
- Guru: hanya Dashboard, Mata Pelajaran (miliknya), Absensi, Scan.
- `kelas.wali_kelas` hanya teks/label, BUKAN relasi ke akun guru dan tidak memberi izin apa pun.
- Hak absensi ditentukan per Mata Pelajaran via `mata_pelajaran.user_id` (guru pengampu), bukan via wali kelas. Banyak guru bisa mengabsen di satu kelas sesuai mapel masing-masing.
- Admin menambah guru lewat menu Guru -> guru otomatis muncul di dropdown pengajar Mata Pelajaran (`User::where('role','guru')`) dan bisa login staff. Guru yang masih mengampu mapel tidak bisa dihapus.

## Sensitive Areas
- Jangan ubah nama tabel/model tanpa menyesuaikan migration, route model binding, dan controller.
- Aksi hapus/bayar sudah memakai POST/DELETE dengan CSRF.
- `laravel_tmp/vendor` sempat parsial karena Composer timeout; jalankan `composer install` sampai selesai sebelum `artisan`.
- Folder PHP native lama sudah dihapus; arsipnya tersimpan di `php_native_backup.tar.gz` (root project) bila perlu referensi.

## Status (update terakhir)
- Manajemen guru oleh admin selesai: `GuruController` (index/store/update/destroy), route resource `guru` (khusus admin), view `guru/index.blade.php`, menu "Guru" di sidebar. Password auto-hash, email unik, role otomatis `guru`. Akun admin tidak bisa dikelola dari sini (404); guru dengan mapel tidak bisa dihapus. Teruji E2E 12/12.
- Fitur foto siswa selesai: kolom `siswa.foto`, upload di SiswaController (store/update/destroy), input file + thumbnail di view siswa, foto juga tampil di portal siswa & kiosk scan. Butuh `php artisan storage:link`.
- Dev-dependencies sudah lengkap (`composer install`). Test suite hijau (2/2).
- Warning "Ambiguous class resolution" flysystem sudah beres: paket `league/flysystem` & `flysystem-local` korup (sisa install via git/source) dihapus lalu reinstall bersih dari dist. Autoload optimize bersih tanpa warning.
- Validasi `image` foto hanya butuh ext `fileinfo` (aktif); `gd` TIDAK wajib karena foto tidak di-resize.
- Deploy: lihat `laravel_tmp/DEPLOY.md` dan `laravel_tmp/.env.production.example`. Jangan jalankan `config:cache` dengan `.env` lokal — cache config harus dibuat di server setelah `.env` production terisi.
