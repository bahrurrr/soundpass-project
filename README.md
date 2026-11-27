# SoundPass — Sistem Reservasi & Penjualan Tiket Konser (Laravel 12 + PostgreSQL)

Aplikasi full-stack reservasi dan penjualan tiket konser menggunakan **Laravel 12** dan **PostgreSQL** (`DB_CONNECTION=pgsql`).

## Fitur Utama
- **6 Tabel PostgreSQL**: `users`, `concerts`, `ticket_categories`, `orders`, `order_items`, `payments`.
- **Login & UI Terpisah**:
  - **Member / User Biasa** (`/login`): Tampilan katalog konser, pencarian, checkout stepper (maksimal 5 tiket per transaksi), daftar *Tiket Saya*, dan E-Tiket digital dengan QR.
  - **Admin & Petugas** (`/admin/login`): Portal khusus staff dengan panel manajemen transaksi, verifikasi pembayaran, check-in tiket, laporan API internal, serta CRUD konser & kategori tiket (khusus Admin).
- **Aturan Bisnis Ketat di Backend**: Validasi batas maksimal 5 tiket per transaksi, `DB::transaction()` + `lockForUpdate()` untuk mencegah *race condition* kuota, serta pengembalian kuota otomatis saat pembatalan pesanan `pending`.
- **REST API & Konsumsi Internal**: 9 endpoint di `/api/*` dengan `API Resources`, dikonsumsi oleh `DashboardController@index` dan `OrderController@report` melalui `INTERNAL_API_URL` (port `8011`).

## Persyaratan Sistem
- PHP >= 8.2 (dengan ekstensi `pdo_pgsql`, `pgsql`)
- Composer
- PostgreSQL (atau pgAdmin 4)

## Setup Database PostgreSQL
1. Buka **pgAdmin 4** atau terminal `psql`, lalu buat database baru untuk aplikasi ini.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi koneksi PostgreSQL (`DB_CONNECTION=pgsql`, host, port, nama database, username, dan password) serta `INTERNAL_API_URL` sesuai environment lokal masing-masing.

## Instalasi, Migrasi & Seeder
Jalankan perintah berikut di dalam folder `soundpass`:
```bash
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate:fresh --seed
```
Seeder akan mengisi:
- **10 Akun User** (1 Admin, 1 Petugas, 1 Member tetap, + 7 Member `id_ID`).
- **9 Konser** (*Senja di Selatan*, *Afterglow Festival*, *Rasi Bintang Tour*, *Neon Sound Festival 2026*, *Symphony of Nusantara Tour*, *Midnight Rock Arena*, *Indie Sunset Sessions*, *Electric Wave Electronic Night*, *Intimate Acoustic Night*) beserta kategori tiketnya.
- **12 Transaksi Contoh** dengan status bervariasi (`pending`, `paid`, `checked_in`, `cancelled`).

## Akun Demo (Seeder)
| Role | Nama | Email | Password | URL Login |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Raka Pratama | `admin@soundpass.id` | `password` | `/admin/login` |
| **Petugas** | Nadia Kusuma | `petugas@soundpass.id` | `password` | `/admin/login` |
| **User (Member)** | Dimas Saputra | `user@soundpass.id` | `password` | `/login` |

## Menjalankan Aplikasi (2 Port Server)
Karena `DashboardController@index` dan `OrderController@report` mengonsumsi REST API internal, jalankan **dua terminal** secara bersamaan di folder `soundpass`:

- **Terminal 1 (Web App — Port 8000):**
  ```bash
  php artisan serve --port=8000
  ```
- **Terminal 2 (Internal API Server — Port 8011):**
  ```bash
  php artisan serve --port=8011
  ```

Akses aplikasi web di: `http://127.0.0.1:8000`  
Dokumentasi endpoint API lengkap tersedia di `API.md` dan panduan demo UAS di `DEMO.md`.
