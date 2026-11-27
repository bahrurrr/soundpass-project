# SoundPass REST API Documentation

Base URL: `http://127.0.0.1:8011/api`

## Daftar Endpoint

| Method | Endpoint | Deskripsi | Status Code |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/concerts` | Daftar konser (filter `?title=`, pagination) | `200 OK` |
| `GET` | `/api/concerts/{id}` | Detail konser beserta kategori tiket | `200 OK` |
| `POST` | `/api/concerts` | Tambah konser baru | `201 Created` |
| `PUT` | `/api/concerts/{id}` | Update data konser | `200 OK` |
| `DELETE` | `/api/concerts/{id}` | Hapus konser | `200 OK` |
| `GET` | `/api/orders` | Daftar transaksi (eager loaded + pagination) | `200 OK` |
| `POST` | `/api/orders` | Buat pesanan tiket baru (maks 5 tiket) | `201 Created` |
| `PUT` | `/api/orders/{id}/verify` | Verifikasi pembayaran (`pending` → `paid`) | `200 OK` |
| `GET` | `/api/stats` | Statistik ringkas dashboard | `200 OK` |

---

## Contoh Response JSON

### 1. `GET /api/stats` (`200 OK`)
```json
{
  "total_concerts": 6,
  "total_tickets_sold": 18,
  "total_revenue": 8250000,
  "pending_orders": 4
}
```

### 2. `GET /api/concerts?title=Neon` (`200 OK`)
```json
{
  "data": [
    {
      "id": 1,
      "title": "Neon Sound Festival 2026",
      "artist_lineup": "Hindia, .Feast, Reality Club, Nadin Amizah",
      "venue": "Jatim Expo Surabaya",
      "event_date": "2026-12-17T18:00:00+00:00",
      "description": "Festival musik indie & alternatif terbesar di Jawa Timur...",
      "status": "upcoming",
      "ticket_categories": [
        {
          "id": 1,
          "concert_id": 1,
          "name": "Festival Standing",
          "type": "standing",
          "price": 250000,
          "quota": 148
        }
      ]
    }
  ]
}
```

### 3. `POST /api/orders` (`201 Created`)
**Request Body:**
```json
{
  "concert_id": 1,
  "payment_method": "qris",
  "user_id": 3,
  "quantities": {
    "1": 2,
    "2": 1
  }
}
```
**Response (`201 Created`):**
```json
{
  "data": {
    "id": 13,
    "booking_code": "TIX-20261127ABCD",
    "order_date": "2026-11-27T06:50:00+00:00",
    "total_tickets": 3,
    "total_price": 950000,
    "status": "pending",
    "user": {
      "id": 3,
      "name": "Dimas Saputra",
      "email": "user@soundpass.id"
    },
    "concert": {
      "id": 1,
      "title": "Neon Sound Festival 2026",
      "venue": "Jatim Expo Surabaya"
    },
    "items": [
      {
        "id": 20,
        "ticket_category_id": 1,
        "category_name": "Festival Standing",
        "quantity": 2,
        "unit_price": 250000,
        "subtotal": 500000
      }
    ],
    "payment": {
      "id": 13,
      "payment_method": "qris",
      "amount": 950000,
      "status": "unpaid",
      "paid_at": null
    }
  }
}
```
