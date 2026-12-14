# API Fitur 1: Penjualan Tiket

Pemesanan, pembayaran (QRIS, e-wallet, virtual account), kode tiket, dan check-in. Alur: pesan → pilih metode → bayar → kode tiket → check-in.

Base URL lokal: `http://127.0.0.1:8000/api/v1` · Semua request memakai header `Accept: application/json`.
Endpoint dengan token: `Authorization: Bearer <access_token>` dari `POST /auth/login`.

## Ringkasan

| Method | URL | Akses | Fungsi |
|---|---|---|---|
| `GET` | `/tickets/availability` | Publik | Harga, kuota, dan tanggal yang bisa dipesan |
| `GET` | `/payment-methods` | Publik | Daftar metode pembayaran |
| `POST` | `/tickets` | Bearer token pengunjung (role customer) | Pesan tiket |
| `POST` | `/tickets/{public_id}/payment` | Bearer token pengunjung (role customer) | Pilih metode bayar dan buat tagihan |
| `POST` | `/tickets/{public_id}/payment/simulate` | Bearer token pengunjung (role customer) | Simulasikan pembayaran berhasil (mode simulasi) |
| `GET` | `/tickets/{public_id}` | Bearer token pengunjung (role customer) | Detail pesanan |
| `GET` | `/tickets?status=&per_page=` | Bearer token pengunjung (role customer) | Riwayat pesanan saya |
| `PATCH` | `/tickets/{public_id}/cancel` | Bearer token pengunjung (role customer) | Batalkan pesanan yang belum dibayar |
| `GET` | `/admin/tickets?status=&date=&q=&per_page=` | Bearer token admin | Daftar pesanan (admin) |
| `GET` | `/admin/tickets/code/{kode}` | Bearer token admin | Cari tiket dengan kode |
| `PATCH` | `/admin/tickets/{id}/check-in` | Bearer token admin | Check-in tiket di gerbang |
| `PATCH` | `/admin/ticket-settings` | Bearer token admin | Ubah harga tiket dan kuota harian |

## Harga, kuota, dan tanggal yang bisa dipesan

`GET /tickets/availability`

**Akses:** Publik

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "price": 3000,
    "daily_quota": 1000,
    "payment_minutes": 15,
    "dates": [
      {
        "date": "2026-12-14",
        "remaining": 992
      },
      "…"
    ]
  }
}
```

## Daftar metode pembayaran

`GET /payment-methods`

**Akses:** Publik

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "key": "qris",
      "group": "qris",
      "name": "QRIS"
    },
    "…"
  ]
}
```

## Pesan tiket

`POST /tickets`

**Akses:** Bearer token **pengunjung** (role customer)

`name` dan `contact` boleh dikosongkan (diisi dari akun). Harga dan total dihitung server; nilai harga di body diabaikan. Batas bayar 15 menit.

**Request body**

```json
{
  "visit_date": "2026-12-14",
  "adult_qty": 2,
  "child_qty": 1
}
```

**Respons sukses — HTTP 201**

```json
{
  "data": {
    "id": 34,
    "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
    "order_code": "T-0334",
    "ticket_code": null,
    "status": "unpaid",
    "status_label": "Menunggu",
    "name": "Pengunjung Contoh",
    "contact": "pengunjung@kemambang.id",
    "visit_date": "2026-12-14",
    "adult_qty": 2,
    "child_qty": 1,
    "quantity": 3,
    "unit_price": 3000,
    "total": 9000,
    "payment": {
      "method": null,
      "method_name": null,
      "group": null,
      "data": null,
      "expires_at": "2026-12-14T11:06:28.000000Z"
    },
    "paid_at": null,
    "checked_in_at": null,
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  },
  "message": "Pesanan dibuat. Pilih metode pembayaran dalam 15 menit."
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token admin dipakai di endpoint pengunjung |
| 422 | Jumlah tiket 0, tanggal lampau / lebih dari 6 hari ke depan, atau kuota tanggal itu tidak cukup |

## Pilih metode bayar dan buat tagihan

`POST /tickets/{public_id}/payment`

**Akses:** Bearer token **pengunjung** (role customer)

`method`: `qris`, `gopay`, `ovo`, `dana`, `shopeepay`, `linkaja`, `va_bca`, `va_bni`, `va_bri`, `va_mandiri`, `va_permata`, `va_bsi`. Memanggil lagi = ganti metode.

**Request body**

```json
{
  "method": "va_bca"
}
```

**Respons sukses — HTTP 200**

```json
{
  "message": "Tagihan dibuat. Selesaikan pembayaran sebelum 18.06.",
  "data": {
    "id": 34,
    "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
    "order_code": "T-0334",
    "ticket_code": null,
    "status": "pending",
    "status_label": "Menunggu",
    "name": "Pengunjung Contoh",
    "contact": "pengunjung@kemambang.id",
    "visit_date": "2026-12-14",
    "adult_qty": 2,
    "child_qty": 1,
    "quantity": 3,
    "unit_price": 3000,
    "total": 9000,
    "payment": {
      "method": "va_bca",
      "method_name": "BCA Virtual Account",
      "group": "va",
      "data": {
        "va_number": "8077039566147646"
      },
      "expires_at": "2026-12-14T11:06:28.000000Z"
    },
    "paid_at": null,
    "checked_in_at": null,
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 404 | Pesanan milik akun lain |
| 409 | Pesanan sudah lunas, kedaluwarsa, atau dibatalkan |
| 422 | Metode tidak dikenal |

## Simulasikan pembayaran berhasil (mode simulasi)

`POST /tickets/{public_id}/payment/simulate`

**Akses:** Bearer token **pengunjung** (role customer)

Hanya tersedia bila `MIDTRANS_SERVER_KEY` kosong. Kode tiket `KMB-xxxx` terbit setelah lunas.

**Respons sukses — HTTP 200**

```json
{
  "message": "Pembayaran berhasil. Kode tiket: KMB-8295",
  "data": {
    "id": 34,
    "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
    "order_code": "T-0334",
    "ticket_code": "KMB-8295",
    "status": "paid",
    "status_label": "Lunas",
    "name": "Pengunjung Contoh",
    "contact": "pengunjung@kemambang.id",
    "visit_date": "2026-12-14",
    "adult_qty": 2,
    "child_qty": 1,
    "quantity": 3,
    "unit_price": 3000,
    "total": 9000,
    "payment": {
      "method": "va_bca",
      "method_name": "BCA Virtual Account",
      "group": "va",
      "data": {
        "va_number": "8077039566147646"
      },
      "expires_at": "2026-12-14T11:06:28.000000Z"
    },
    "paid_at": "2026-12-14T10:51:28.000000Z",
    "checked_in_at": null,
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 404 | Pesanan milik akun lain, atau server memakai Midtrans |
| 409 | Belum memilih metode bayar atau pesanan sudah ditutup |

## Detail pesanan

`GET /tickets/{public_id}`

**Akses:** Bearer token **pengunjung** (role customer)

Status diperbarui otomatis (kedaluwarsa / dicek ke gateway).

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "id": 34,
    "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
    "order_code": "T-0334",
    "ticket_code": "KMB-8295",
    "status": "paid",
    "status_label": "Lunas",
    "name": "Pengunjung Contoh",
    "contact": "pengunjung@kemambang.id",
    "visit_date": "2026-12-14",
    "adult_qty": 2,
    "child_qty": 1,
    "quantity": 3,
    "unit_price": 3000,
    "total": 9000,
    "payment": {
      "method": "va_bca",
      "method_name": "BCA Virtual Account",
      "group": "va",
      "data": {
        "va_number": "8077039566147646"
      },
      "expires_at": "2026-12-14T11:06:28.000000Z"
    },
    "paid_at": "2026-12-14T10:51:28.000000Z",
    "checked_in_at": null,
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 404 | Pesanan milik akun lain |

## Riwayat pesanan saya

`GET /tickets?status=&per_page=`

**Akses:** Bearer token **pengunjung** (role customer)

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "id": 34,
      "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
      "order_code": "T-0334",
      "ticket_code": "KMB-8295",
      "status": "paid",
      "status_label": "Lunas",
      "name": "Pengunjung Contoh",
      "contact": "pengunjung@kemambang.id",
      "visit_date": "2026-12-14",
      "adult_qty": 2,
      "child_qty": 1,
      "quantity": 3,
      "unit_price": 3000,
      "total": 9000,
      "payment": {
        "method": "va_bca",
        "method_name": "BCA Virtual Account",
        "group": "va",
        "data": {
          "va_number": "8077039566147646"
        },
        "expires_at": "2026-12-14T11:06:28.000000Z"
      },
      "paid_at": "2026-12-14T10:51:28.000000Z",
      "checked_in_at": null,
      "user_id": 2,
      "created_at": "2026-12-14T10:51:28.000000Z"
    }
  ],
  "links": "{ first, last, prev, next }",
  "meta": {
    "current_page": 1,
    "per_page": 5,
    "total": 1,
    "last_page": 1
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token admin dipakai di endpoint pengunjung |

## Batalkan pesanan yang belum dibayar

`PATCH /tickets/{public_id}/cancel`

**Akses:** Bearer token **pengunjung** (role customer)

**Respons sukses — HTTP 200**

```json
{
  "message": "Pesanan dibatalkan.",
  "data": {
    "id": 35,
    "public_id": "0a833259-70c1-4dee-b36f-57a5f9eaf653",
    "order_code": "T-5525",
    "ticket_code": null,
    "status": "cancelled",
    "status_label": "Dibatalkan",
    "name": "Pengunjung Contoh",
    "contact": "pengunjung@kemambang.id",
    "visit_date": "2026-12-14",
    "adult_qty": 1,
    "child_qty": 0,
    "quantity": 1,
    "unit_price": 3000,
    "total": 3000,
    "payment": {
      "method": null,
      "method_name": null,
      "group": null,
      "data": null,
      "expires_at": "2026-12-14T11:06:28.000000Z"
    },
    "paid_at": null,
    "checked_in_at": null,
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 404 | Pesanan milik akun lain |
| 409 | Pesanan sudah lunas atau sudah ditutup |

## Daftar pesanan (admin)

`GET /admin/tickets?status=&date=&q=&per_page=`

**Akses:** Bearer token **admin**

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "id": 34,
      "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
      "order_code": "T-0334",
      "ticket_code": "KMB-8295",
      "status": "paid",
      "status_label": "Lunas",
      "name": "Pengunjung Contoh",
      "contact": "pengunjung@kemambang.id",
      "visit_date": "2026-12-14",
      "adult_qty": 2,
      "child_qty": 1,
      "quantity": 3,
      "unit_price": 3000,
      "total": 9000,
      "payment": {
        "method": "va_bca",
        "method_name": "BCA Virtual Account",
        "group": "va",
        "data": {
          "va_number": "8077039566147646"
        },
        "expires_at": "2026-12-14T11:06:28.000000Z"
      },
      "paid_at": "2026-12-14T10:51:28.000000Z",
      "checked_in_at": null,
      "user_id": 2,
      "created_at": "2026-12-14T10:51:28.000000Z"
    },
    "…"
  ],
  "links": "{ first, last, prev, next }",
  "meta": {
    "current_page": 1,
    "per_page": 2,
    "total": 34,
    "last_page": 17
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |

## Cari tiket dengan kode

`GET /admin/tickets/code/{kode}`

**Akses:** Bearer token **admin**

Kode boleh ditulis `4821` atau `KMB-4821`.

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "id": 34,
    "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
    "order_code": "T-0334",
    "ticket_code": "KMB-8295",
    "status": "paid",
    "status_label": "Lunas",
    "name": "Pengunjung Contoh",
    "contact": "pengunjung@kemambang.id",
    "visit_date": "2026-12-14",
    "adult_qty": 2,
    "child_qty": 1,
    "quantity": 3,
    "unit_price": 3000,
    "total": 9000,
    "payment": {
      "method": "va_bca",
      "method_name": "BCA Virtual Account",
      "group": "va",
      "data": {
        "va_number": "8077039566147646"
      },
      "expires_at": "2026-12-14T11:06:28.000000Z"
    },
    "paid_at": "2026-12-14T10:51:28.000000Z",
    "checked_in_at": null,
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 404 | Kode tidak ditemukan |

## Check-in tiket di gerbang

`PATCH /admin/tickets/{id}/check-in`

**Akses:** Bearer token **admin**

**Respons sukses — HTTP 200**

```json
{
  "message": "Check-in berhasil — KMB-8295 masuk.",
  "data": {
    "id": 34,
    "public_id": "1cd985fb-8f8e-4552-9239-5e663b170ba0",
    "order_code": "T-0334",
    "ticket_code": "KMB-8295",
    "status": "paid",
    "status_label": "Sudah dipakai",
    "name": "Pengunjung Contoh",
    "contact": "pengunjung@kemambang.id",
    "visit_date": "2026-12-14",
    "adult_qty": 2,
    "child_qty": 1,
    "quantity": 3,
    "unit_price": 3000,
    "total": 9000,
    "payment": {
      "method": "va_bca",
      "method_name": "BCA Virtual Account",
      "group": "va",
      "data": {
        "va_number": "8077039566147646"
      },
      "expires_at": "2026-12-14T11:06:28.000000Z"
    },
    "paid_at": "2026-12-14T10:51:28.000000Z",
    "checked_in_at": "2026-12-14T10:51:28.000000Z",
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 404 | Pesanan tidak ada |
| 409 | Belum lunas, sudah dipakai, atau bukan tanggal kunjungannya |

## Ubah harga tiket dan kuota harian

`PATCH /admin/ticket-settings`

**Akses:** Bearer token **admin**

**Request body**

```json
{
  "harga_tiket": 3000,
  "kuota_harian": 1000
}
```

**Respons sukses — HTTP 200**

```json
{
  "message": "Harga dan kuota disimpan.",
  "data": {
    "price": 3000,
    "daily_quota": 1000
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 422 | Harga < 0 atau kuota < 1 |

## Format error

Semua error berbentuk JSON:

```json
{ "message": "The given data was invalid.", "errors": { "field": ["pesan"] } }
```

`401` token tidak ada / tidak valid · `403` role tidak sesuai · `404` data tidak ditemukan atau bukan milikmu · `409` konflik status · `422` validasi gagal · `429` terlalu banyak percobaan.
