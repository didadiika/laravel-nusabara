# Elang Nusa Bara - Laravel 13

Hasil konversi aplikasi CodeIgniter 3 `ci3-elangnusa`. Tampilan, alamat URL, tabel database,
rumus, dan alur prosesnya sama dengan aplikasi asli, ditambah perbaikan di bawah ini.

## Perbaikan setelah konversi (23-12-2026)

- Total pembayaran di detail pembelian tidak lagi terhitung dua kali.
- Data Supplier bisa diurutkan menurut nama.
- Mode maintenance, halaman login, dan halaman maintenance memakai tabel yang sama: `app_settings`.
- Payroll: model pegawai, jabatan, slip gaji dilengkapi. Alamat: `/bayar-gaji`.
- Invoice lama: daftar dan input dialihkan ke menu Penjualan; cetak dan riwayat pembayaran berfungsi lagi.
- Semua form, AJAX, dan link aksi memakai token CSRF; aksi yang mengubah data hanya menerima POST.
  Form baru wajib memakai `@csrf`; link aksi baru memakai `<a data-post href="...">` (opsional `data-confirm="..."`).
- Data dari database ditampilkan dengan `{{ }}` / `e()` (aman dari XSS).

## Menjalankan (Laragon)

1. Pakai PHP **8.3 atau lebih baru** (Laragon > PHP > Version).
2. Document root: `D:/laragon/www/laravel-nusabara/public`, aktifkan SSL (`.htaccess` memaksa HTTPS seperti aplikasi asli).
3. Buka https://laravel-nusabara.test

`vendor/` sudah disertakan. Bila perlu memasang ulang: `composer install`.
Database memakai database yang sudah ada.

## Migration

1. **Sekali saja, di komputer lokal** (database lengkap): `php artisan migration:dari-database`
   Membaca struktur database di `.env` dan menulis satu file migration per tabel ke `database/migrations`.
   Hanya membaca, tidak mengubah database. Tambahkan `--ulang` bila struktur berubah dan ingin dibuat ulang.
2. `php artisan migrate` (di server online: `php artisan migrate --force`).
   Tabel yang sudah ada dilewati, hanya tabel yang belum ada yang dibuat. Yang dibuat strukturnya saja, tanpa data.

Dengan `APP_ENV=production`, perintah `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `migrate:rollback`, dan `db:wipe` ditolak.

## Padanan folder

| CodeIgniter 3 | Laravel 13 |
|---|---|
| application/controllers/Penjualan.php | app/Http/Controllers/PenjualanController.php |
| application/controllers/BaseController.php (masa berlaku, cek login) | app/Http/Middleware/CekMasaBerlaku.php, CekLogin.php |
| application/models/Sales_model.php | app/Models/SalesModel.php |
| application/views/**.php | resources/views/**.blade.php |
| application/helpers | app/Helpers |
| application/libraries/Enkripsi_url.php | app/Libraries/EnkripsiUrl.php (`enkripsi_url()`) |
| dbutil->backup() | app/Libraries/BackupDatabase.php |
| input->post('x', TRUE) | `xss_clean()` (app/Libraries/XssFilter.php) |
| application/config/routes.php + URL otomatis | routes/web.php |
| assets/ | public/assets/ |
| db/ | database/sql/ |
| backup-auto-db/ | backup-auto-db/ (tidak bisa dibuka dari browser) |

## Server online

`APP_ENV=production`, `APP_DEBUG=false`, document root ke folder `public`, folder `storage` dan `bootstrap/cache` bisa ditulis.
Nginx (aaPanel): pakai URL rewrite bawaan "laravel5".
