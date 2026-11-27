# SoundPass — Sistem Reservasi & Penjualan Tiket Konser (Laravel 12 + PostgreSQL)

Aplikasi full-stack reservasi dan penjualan tiket konser menggunakan **Laravel 12** dan **PostgreSQL**.

## Persyaratan Sistem
- PHP >= 8.2 (dengan ekstensi `pdo_pgsql`, `pgsql`)
- Composer
- PostgreSQL (atau pgAdmin 4)

## Setup Database PostgreSQL (pgAdmin / psql)
1. Buka **pgAdmin 4** atau terminal `psql`.
2. Buat database baru bernama `soundpass`.
3. Sesuaikan konfigurasi `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=soundpass_db
   DB_USERNAME=postgres
   DB_PASSWORD=12345678

   INTERNAL_API_URL=http://127.0.0.1:8011
   APP_FAKER_LOCALE=id_ID
   ```

## Instalasi & Migrasi
```bash
composer install
php artisan key:generate
php artisan migrate:fresh --seed
```

## Akun Demo (Seeder)
| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Raka Pratama | `admin@soundpass.id` | `password` |
| **Petugas** | Nadia Kusuma | `petugas@soundpass.id` | `password` |
| **User** | Dimas Saputra | `user@soundpass.id` | `password` |

## Menjalankan Aplikasi (2 Port Server)
Karena `DashboardController@index` dan `OrderController@report` mengonsumsi REST API internal, jalankan **dua terminal** secara bersamaan:

- **Terminal 1 (Web App — Port 8000):**
  ```bash
  php artisan serve --port=8000
  ```
- **Terminal 2 (Internal API Server — Port 8011):**
  ```bash
  php artisan serve --port=8011
  ```

Akses aplikasi di: `http://127.0.0.1:8000`
