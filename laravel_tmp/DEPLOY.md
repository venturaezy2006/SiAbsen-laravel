# Panduan Deploy SiAbsen (Laravel 12)

Aplikasi absensi sekolah. Stack: PHP 8.2, Laravel 12, MySQL, Blade + Tailwind CDN.

## 1. Persyaratan Server

- PHP >= 8.2 dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `ctype`, `json`, `bcmath`, `fileinfo` (validasi MIME foto siswa). Ekstensi `gd` TIDAK wajib karena foto hanya disimpan, tidak di-resize.
- MySQL / MariaDB
- Composer 2
- Web server: Apache (mod_rewrite aktif) atau Nginx
- Akses tulis ke `storage/` dan `bootstrap/cache/`

## 2. Upload Kode

Upload seluruh isi `laravel_tmp/` ke server. **Jangan** ikutkan:
`vendor/`, `node_modules/`, `.env`, `public/storage` (symlink), `storage/*.key`.
Semua sudah masuk `.gitignore`.

## 3. Konfigurasi Environment

```bash
cp .env.production.example .env
# Edit .env: isi DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL, SESSION_DOMAIN
php artisan key:generate
```

Pastikan di `.env`:
- `APP_ENV=production`
- `APP_DEBUG=false`  (WAJIB — jangan bocorkan stack trace ke publik)
- `APP_URL=https://domain-anda.com`

## 4. Dependency (mode production)

```bash
composer install --no-dev --optimize-autoloader
```

`--no-dev` tidak memasang phpunit/pint/faker (tidak diperlukan di production).
Catatan: seeder demo butuh faker (dev). Jika perlu seed data demo, lihat langkah 5b.

## 5. Database

```bash
php artisan migrate --force
```

### 5b. (Opsional) Data demo
Seeder memakai faker yang hanya ada di dependency dev. Jika butuh data contoh,
jalankan `composer install` (dengan dev) lalu `php artisan db:seed --force`,
atau isi data lewat UI admin.

## 6. Storage Symlink (WAJIB untuk foto siswa)

```bash
php artisan storage:link
```

Foto siswa disimpan di `storage/app/public/siswa` dan diakses via `public/storage`.
Tanpa symlink ini, foto tidak akan tampil.

## 7. Cache Optimasi (jalankan DI SERVER, setelah .env final)

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

> Penting: jalankan ini SETELAH `.env` production terisi. Jika `.env` berubah,
> ulangi `php artisan config:cache` (atau `php artisan optimize:clear` lalu cache ulang).

Singkatnya bisa: `php artisan optimize`

## 8. Web Server Document Root

Arahkan document root ke folder **`public/`**, bukan root proyek.
File sensitif (`.env`, `vendor`) berada di atas `public/` agar tidak dapat diakses publik.

### Apache (.htaccess sudah tersedia di public/)
Pastikan `AllowOverride All` dan `mod_rewrite` aktif.

### Nginx
```nginx
root /path/ke/laravel_tmp/public;
index index.php;
location / { try_files $uri $uri/ /index.php?$query_string; }
location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    include fastcgi_params;
}
```

## 9. Izin Folder

```bash
chmod -R 775 storage bootstrap/cache
# sesuaikan owner ke user web server, mis: www-data
chown -R www-data:www-data storage bootstrap/cache
```

## 10. Verifikasi Pasca-Deploy

- Buka `APP_URL` → halaman login muncul
- Login admin → tambah siswa dengan foto → foto tampil di tabel
- Cek halaman scan & portal siswa menampilkan foto
- Login admin → menu **Guru** → tambah guru baru
- Cek guru baru muncul di dropdown pengajar saat tambah Mata Pelajaran
- Logout, login dengan akun guru tadi → masuk dashboard guru (menu terbatas)
- Pastikan halaman error TIDAK menampilkan stack trace (artinya `APP_DEBUG=false`)

## Update Berikutnya

```bash
php artisan down
git pull            # atau upload ulang
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
php artisan up
```

## Akun Demo (ganti/hapus sebelum produksi nyata)

- Admin: `admin@siabsen.sch.id` / `admin123`
- Guru:  `guru@siabsen.sch.id` / `guru123`
- Siswa: NIS `2024001` / tanggal lahir `2008-04-15`
