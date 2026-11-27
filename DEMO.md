# Skenario Demo UAS — SoundPass

## Persiapan Sebelum Demo
1. Pastikan PostgreSQL aktif dan database `soundpass` sudah di-seed (`php artisan migrate:fresh --seed`).
2. Jalankan 2 server di terminal terpisah:
   - `php artisan serve --port=8000`
   - `php artisan serve --port=8011`

## Urutan Skenario Demo

### 1. Katalog Publik & Pencarian
- Buka `http://127.0.0.1:8000/concerts` tanpa login.
- Tunjukkan 6 konser hasil seeder dan fitur pencarian (`?search=`) serta pagination.

### 2. Alur Pembeli (`user@soundpass.id` / `password`)
- Login sebagai **Dimas Saputra** (`user@soundpass.id`).
- Lihat **Dashboard** (statistik diambil dari `http://127.0.0.1:8011/api/stats`).
- Pilih konser, coba input lebih dari 5 tiket untuk menunjukkan validasi batas maksimal 5 tiket berbahasa Indonesia.
- Pesan 2 tiket dengan metode `qris` → diarahkan ke halaman **E-Tiket** (`status: pending`).
- Klik **Konfirmasi Bayar** → status berubah menjadi `paid` dan `paid_at` terisi.

### 3. Alur Petugas (`petugas@soundpass.id` / `password`)
- Login sebagai **Nadia Kusuma** (`petugas@soundpass.id`).
- Buka menu **Transaksi** (`/orders`) dan **Laporan API** (`/orders/report` yang mengambil data dari `/api/orders`).
- Lakukan **Check-in** pada order berstatus `paid` → status berubah menjadi `checked_in`.

### 4. Alur Admin (`admin@soundpass.id` / `password`)
- Login sebagai **Raka Pratama** (`admin@soundpass.id`).
- Buka menu **Konser** → tambah/edit konser.
- Buka menu **Kategori Tiket** → tambah/edit kategori tiket.
