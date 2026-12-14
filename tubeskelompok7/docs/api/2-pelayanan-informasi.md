# API Fitur 2: Pelayanan Informasi

Jam buka, harga, alamat, fasilitas, dan pengumuman.

Base URL lokal: `http://127.0.0.1:8000/api/v1` · Semua request memakai header `Accept: application/json`.
Endpoint dengan token: `Authorization: Bearer <access_token>` dari `POST /auth/login`.

## Ringkasan

| Method | URL | Akses | Fungsi |
|---|---|---|---|
| `GET` | `/info` | Publik | Informasi taman |
| `GET` | `/announcements?per_page=` | Publik | Pengumuman aktif yang akan datang |
| `PUT` | `/admin/info` | Bearer token admin | Ubah informasi taman |
| `POST` | `/admin/announcements` | Bearer token admin | Tambah pengumuman |
| `PUT` | `/admin/announcements/{id}` | Bearer token admin | Ubah pengumuman |
| `GET` | `/admin/announcements?status=&per_page=` | Bearer token admin | Semua pengumuman termasuk draf |
| `DELETE` | `/admin/announcements/{id}` | Bearer token admin | Hapus pengumuman |

## Informasi taman

`GET /info`

**Akses:** Publik

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "opening_hours": {
      "open": "07.00",
      "close": "18.00"
    },
    "ticket_price": 3000,
    "address": "Jl. Karang Kobar No.9, Purwokerto Utara",
    "full_address": "Taman Mas Kemambang · Jl. Karang Kobar No.9, Glempang, Bancarkembar, Kec. Purwokerto Utara, Kabupaten Banyumas, Jawa Tengah 53115",
    "facilities": [
      "Musala",
      "…"
    ]
  }
}
```

## Pengumuman aktif yang akan datang

`GET /announcements?per_page=`

**Akses:** Publik

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "id": 2,
      "title": "Wahana perahu dibuka kembali",
      "detail": "Mulai pukul 09.00",
      "starts_at": "2026-12-14T02:00:00.000000Z",
      "status": "aktif"
    },
    "…"
  ],
  "links": "{ first, last, prev, next }",
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 2,
    "last_page": 1
  }
}
```

## Ubah informasi taman

`PUT /admin/info`

**Akses:** Bearer token **admin**

`fasilitas` = daftar lengkap fasilitas aktif; `fasilitas_baru` opsional untuk menambah satu.

**Request body**

```json
{
  "jam_buka": "07.00",
  "jam_tutup": "18.00",
  "harga_tiket": 3000,
  "alamat": "Jl. Karang Kobar No.9, Purwokerto Utara",
  "fasilitas": [
    "Musala",
    "Toilet Umum",
    "Area Parkir"
  ],
  "fasilitas_baru": "Kuliner"
}
```

**Respons sukses — HTTP 200**

```json
{
  "message": "Informasi taman disimpan.",
  "data": {
    "opening_hours": {
      "open": "07.00",
      "close": "18.00"
    },
    "ticket_price": 3000,
    "address": "Jl. Karang Kobar No.9, Purwokerto Utara",
    "facilities": [
      "Musala",
      "…"
    ]
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 422 | Format jam bukan HH.MM / HH:MM, alamat kosong, harga tidak valid |

## Tambah pengumuman

`POST /admin/announcements`

**Akses:** Bearer token **admin**

**Request body**

```json
{
  "title": "Lomba mewarnai anak",
  "detail": "Minggu pagi · Pendopo",
  "starts_at": "2030-01-05 08:00",
  "status": "aktif"
}
```

**Respons sukses — HTTP 201**

```json
{
  "data": {
    "id": 4,
    "title": "Lomba mewarnai anak",
    "detail": "Minggu pagi · Pendopo",
    "starts_at": "2030-01-05T01:00:00.000000Z",
    "status": "aktif"
  },
  "message": "Pengumuman ditambahkan."
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 422 | Judul / tanggal kosong atau status bukan aktif / draf |

## Ubah pengumuman

`PUT /admin/announcements/{id}`

**Akses:** Bearer token **admin**

**Request body**

```json
{
  "title": "Lomba mewarnai anak",
  "detail": "Ditunda",
  "starts_at": "2030-01-12 08:00",
  "status": "draf"
}
```

**Respons sukses — HTTP 200**

```json
{
  "message": "Pengumuman diperbarui.",
  "data": {
    "id": 4,
    "title": "Lomba mewarnai anak",
    "detail": "Ditunda",
    "starts_at": "2030-01-12T01:00:00.000000Z",
    "status": "draf"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 404 | Pengumuman tidak ada |
| 422 | Data tidak valid |

## Semua pengumuman termasuk draf

`GET /admin/announcements?status=&per_page=`

**Akses:** Bearer token **admin**

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "id": 4,
      "title": "Lomba mewarnai anak",
      "detail": "Ditunda",
      "starts_at": "2030-01-12T01:00:00.000000Z",
      "status": "draf"
    },
    "…"
  ],
  "links": "{ first, last, prev, next }",
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 2,
    "last_page": 1
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |

## Hapus pengumuman

`DELETE /admin/announcements/{id}`

**Akses:** Bearer token **admin**

**Respons sukses — HTTP 200**

```json
{
  "message": "Pengumuman dihapus."
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 404 | Pengumuman tidak ada |

## Format error

Semua error berbentuk JSON:

```json
{ "message": "The given data was invalid.", "errors": { "field": ["pesan"] } }
```

`401` token tidak ada / tidak valid · `403` role tidak sesuai · `404` data tidak ditemukan atau bukan milikmu · `409` konflik status · `422` validasi gagal · `429` terlalu banyak percobaan.
