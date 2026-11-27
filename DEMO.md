# Skenario Demo UAS — SoundPass

## Persiapan Sebelum Demo

1. Pastikan **PostgreSQL aktif** dan `.env` sudah dikonfigurasi dengan kredensial yang benar.
2. Reset dan isi ulang data:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Jalankan **2 terminal** sekaligus di folder `soundpass`:
   - **Terminal 1 (Web App):** `php artisan serve --port=8000`
   - **Terminal 2 (Internal API):** `php artisan serve --port=8011`
4. Buka browser ke `http://127.0.0.1:8000`

> ⚠️ **Penting**: Terminal 2 (port 8011) harus sudah jalan **sebelum** membuka Dashboard Admin, karena statistik diambil dari `Http::get('.../api/stats')`. Kalau tidak jalan, angka statistik akan muncul 0 dengan pesan "Server API offline".

---

## Akun Demo

| Role | Email | Password | URL Login |
|---|---|---|---|
| Admin | `admin@soundpass.id` | `password` | `/admin/login` |
| Petugas | `petugas@soundpass.id` | `password` | `/admin/login` |
| User | `user@soundpass.id` | `password` | `/login` |

---

## Urutan Skenario Demo

### Skenario 1 — Katalog Publik (Tanpa Login)
1. Buka `http://127.0.0.1:8000/concerts` **tanpa login**.
2. Tunjukkan **9 konser** hasil seeder (berbagai venue: Jakarta, Surabaya, Bali, Tangerang, Malang).
3. Coba fitur pencarian di searchbar — pencarian menggunakan `ILIKE` (PostgreSQL, case-insensitive).
4. Klik salah satu konser → lihat halaman detail dengan daftar kategori tiket, harga, dan sisa kuota.
5. Coba klik "Beli Tiket" → sistem redirect ke halaman `/login` karena belum login.

---

### Skenario 2 — Alur User Biasa (Member)
1. Buka `/login` (halaman login khusus Member, bukan `/admin/login`).
2. Login sebagai **Dimas Saputra** (`user@soundpass.id` / `password`).
3. Setelah login, otomatis diarahkan ke **Katalog Konser** (bukan dashboard statistik).
4. Pilih konser mana saja → klik detail → pilih kategori tiket.
5. **Demo validasi batas 5 tiket**: coba input angka total > 5 → tombol checkout disable di JS, dan kalau bypass lewat form, server menolak dengan pesan bahasa Indonesia.
6. Set total 2 tiket, pilih metode **QRIS** → klik "Pesan Sekarang".
7. Lihat **E-Tiket digital** muncul dengan:
   - Kode booking format `TIX-YYYYMMDDXXXX`
   - Status: **PENDING** 🔴
   - Detail tiket (konser, venue, kategori, harga)
8. Klik **"Konfirmasi Pembayaran"** (simulasi bayar) → status berubah **PAID** ✅.
9. Buka menu **"Tiket Saya"** (`/my-orders`) → terlihat semua riwayat pesanan.
10. Coba **batalkan** pesanan yang masih pending → konfirmasi → kuota tiket dikembalikan.

---

### Skenario 3 — Alur Petugas
1. Logout, lalu buka `/admin/login` (halaman terpisah, desain berbeda — panel promo di kiri).
2. Login sebagai **Nadia Kusuma** (`petugas@soundpass.id` / `password`).
3. Diarahkan ke **Dashboard Staff** — 4 kartu statistik:
   - Total Konser Aktif
   - Total Tiket Terjual
   - Total Pendapatan
   - Pesanan Pending
4. Data statistik ini diambil dari `GET /api/stats` via `Http::get()` — tunjukkan ke dosen bahwa web app mengonsumsi REST API internalnya sendiri.
5. Buka menu **Transaksi** (`/orders`):
   - Lihat semua transaksi dari semua user.
   - Filter by status (pending, paid, dll.).
   - Klik tombol **"Verifikasi Bayar"** pada pesanan berstatus `pending` → status berubah `paid`, `paid_at` terisi.
   - Klik tombol **"Check-in"** pada pesanan berstatus `paid` → status berubah `checked_in`.
6. Buka menu **Laporan API** (`/orders/report`):
   - Data ditampilkan dari `GET /api/orders` (port 8011).
   - Ini membuktikan konsumsi REST API internal — berbeda dari query Eloquent langsung.
7. Tunjukkan bahwa menu **"Konser"** dan **"Kategori Tiket"** tidak ada / tidak bisa diakses oleh Petugas.

---

### Skenario 4 — Alur Admin
1. Logout, login sebagai **Raka Pratama** (`admin@soundpass.id` / `password`).
2. Dashboard sama dengan Petugas, tapi ada tambahan menu **"Konser"** dan **"Kategori Tiket"**.
3. Buka **Konser** → tunjukkan daftar 9 konser.
4. Klik **"Tambah Konser"** → isi form → simpan.
5. Klik **"Edit"** salah satu konser → ubah venue/tanggal → simpan.
6. Buka **Kategori Tiket** → tambah kategori tiket baru untuk salah satu konser.
7. Kembali ke halaman `/concerts` → konser baru sudah muncul di katalog publik.

---

### Skenario 5 — REST API (Bonus, Jika Diminta Dosen)
1. Buka browser/Postman ke `http://127.0.0.1:8011/api/concerts` → JSON daftar konser dengan pagination.
2. `http://127.0.0.1:8011/api/concerts/1` → detail konser + nested `ticket_categories`.
3. `http://127.0.0.1:8011/api/stats` → JSON statistik real-time.
4. `http://127.0.0.1:8011/api/orders` → JSON daftar transaksi dengan eager-loaded relasi.
5. Tunjukkan response `OrderResource` yang nested: `user`, `concert`, `items[]`, `payment`.

---

## Poin Teknis yang Bisa Ditekankan

| Poin | Lokasi Kode |
|---|---|
| `DB::transaction()` + `lockForUpdate()` | `OrderController@store` |
| Harga dihitung di backend, bukan dari form | `OrderController@store` |
| Validasi batas 5 tiket di Form Request | `StoreOrderRequest@withValidator` |
| Eager Loading mencegah N+1 | Semua controller yang query order |
| `Http::get()` konsumsi internal API | `DashboardController@index`, `OrderController@report` |
| Middleware `CheckRole` dengan parameter | `CheckRole.php`, `routes/web.php` |
| Dua halaman login terpisah | `AuthController`, `auth/login.blade.php`, `auth/admin-login.blade.php` |
| `updateOrCreate()` di seeder | `UserSeeder`, `ConcertSeeder` |
| Fallback `$apiOffline` kalau API mati | `DashboardController@index` |

---

*SoundPass — Final Project Pemrograman Framework (WPF) · Semester 3 · 2026*
