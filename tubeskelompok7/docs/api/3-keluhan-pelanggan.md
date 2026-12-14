# API Fitur 3: Keluhan Pelanggan

Pengunjung mengirim keluhan dan memantau balasan; admin menanggapi.

Base URL lokal: `http://127.0.0.1:8000/api/v1` · Semua request memakai header `Accept: application/json`.
Endpoint dengan token: `Authorization: Bearer <access_token>` dari `POST /auth/login`.

## Ringkasan

| Method | URL | Akses | Fungsi |
|---|---|---|---|
| `GET` | `/complaints/options` | Publik | Pilihan kategori dan status |
| `POST` | `/complaints` | Bearer token pengunjung (role customer) | Kirim keluhan |
| `GET` | `/complaints?per_page=` | Bearer token pengunjung (role customer) | Keluhan saya |
| `GET` | `/admin/complaints?status=&category=&q=&per_page=` | Bearer token admin | Daftar keluhan (admin) |
| `PATCH` | `/admin/complaints/{id}` | Bearer token admin | Balas dan ubah status keluhan |
| `GET` | `/complaints/{id}` | Bearer token pengunjung (role customer) | Detail keluhan saya (beserta balasan) |
| `GET` | `/admin/complaints/{id}` | Bearer token admin | Detail keluhan (admin) |

## Pilihan kategori dan status

`GET /complaints/options`

**Akses:** Publik

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "categories": [
      "Kebersihan",
      "…"
    ],
    "statuses": {
      "baru": "Baru",
      "diproses": "Diproses",
      "selesai": "Selesai"
    }
  }
}
```

## Kirim keluhan

`POST /complaints`

**Akses:** Bearer token **pengunjung** (role customer)

Untuk melampirkan foto, kirim sebagai `multipart/form-data` dengan field file `photo` (jpg/png, maks 4 MB). `name` diisi dari akun bila kosong.

**Request body**

```json
{
  "category": "Kebersihan",
  "location": "Toilet area timur",
  "description": "Tisu di toilet area timur habis sejak pagi."
}
```

**Respons sukses — HTTP 201**

```json
{
  "data": {
    "id": 6,
    "code": "K-006",
    "name": "Pengunjung Contoh",
    "category": "Kebersihan",
    "location": "Toilet area timur",
    "description": "Tisu di toilet area timur habis sejak pagi.",
    "photo_url": null,
    "status": "baru",
    "status_label": "Baru",
    "reply": null,
    "replied_at": null,
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  },
  "message": "Keluhan terkirim dengan kode K-006."
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token admin dipakai di endpoint pengunjung |
| 422 | Kategori bukan Kebersihan/Fasilitas/Pelayanan/Keamanan, lokasi kosong, deskripsi < 10 karakter, file bukan gambar |
| 429 | Lebih dari 10 keluhan per menit |

## Keluhan saya

`GET /complaints?per_page=`

**Akses:** Bearer token **pengunjung** (role customer)

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "id": 6,
      "code": "K-006",
      "name": "Pengunjung Contoh",
      "category": "Kebersihan",
      "location": "Toilet area timur",
      "description": "Tisu di toilet area timur habis sejak pagi.",
      "photo_url": null,
      "status": "baru",
      "status_label": "Baru",
      "reply": null,
      "replied_at": null,
      "user_id": 2,
      "created_at": "2026-12-14T10:51:28.000000Z"
    }
  ],
  "links": "{ first, last, prev, next }",
  "meta": {
    "current_page": 1,
    "per_page": 10,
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

## Daftar keluhan (admin)

`GET /admin/complaints?status=&category=&q=&per_page=`

**Akses:** Bearer token **admin**

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "id": 6,
      "code": "K-006",
      "name": "Pengunjung Contoh",
      "category": "Kebersihan",
      "location": "Toilet area timur",
      "description": "Tisu di toilet area timur habis sejak pagi.",
      "photo_url": null,
      "status": "baru",
      "status_label": "Baru",
      "reply": null,
      "replied_at": null,
      "user_id": 2,
      "created_at": "2026-12-14T10:51:28.000000Z"
    },
    "…"
  ],
  "links": "{ first, last, prev, next }",
  "meta": {
    "current_page": 1,
    "per_page": 2,
    "total": 3,
    "last_page": 2
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |

## Balas dan ubah status keluhan

`PATCH /admin/complaints/{id}`

**Akses:** Bearer token **admin**

Status hanya boleh maju: `baru` → `diproses` → `selesai`.

**Request body**

```json
{
  "reply": "Petugas kebersihan segera menuju lokasi.",
  "status": "diproses"
}
```

**Respons sukses — HTTP 200**

```json
{
  "message": "Tanggapan tersimpan untuk K-006.",
  "data": {
    "id": 6,
    "code": "K-006",
    "name": "Pengunjung Contoh",
    "category": "Kebersihan",
    "location": "Toilet area timur",
    "description": "Tisu di toilet area timur habis sejak pagi.",
    "photo_url": null,
    "status": "diproses",
    "status_label": "Diproses",
    "reply": "Petugas kebersihan segera menuju lokasi.",
    "replied_at": "2026-12-14T10:51:28.000000Z",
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
| 404 | Keluhan tidak ada |
| 409 | Status dikembalikan, misalnya selesai → baru |
| 422 | Status tidak dikenal |

## Detail keluhan saya (beserta balasan)

`GET /complaints/{id}`

**Akses:** Bearer token **pengunjung** (role customer)

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "id": 6,
    "code": "K-006",
    "name": "Pengunjung Contoh",
    "category": "Kebersihan",
    "location": "Toilet area timur",
    "description": "Tisu di toilet area timur habis sejak pagi.",
    "photo_url": null,
    "status": "diproses",
    "status_label": "Diproses",
    "reply": "Petugas kebersihan segera menuju lokasi.",
    "replied_at": "2026-12-14T10:51:28.000000Z",
    "user_id": 2,
    "created_at": "2026-12-14T10:51:28.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 404 | Keluhan milik akun lain |

## Detail keluhan (admin)

`GET /admin/complaints/{id}`

**Akses:** Bearer token **admin**

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "id": 6,
    "code": "K-006",
    "name": "Pengunjung Contoh",
    "category": "Kebersihan",
    "location": "Toilet area timur",
    "description": "Tisu di toilet area timur habis sejak pagi.",
    "photo_url": null,
    "status": "diproses",
    "status_label": "Diproses",
    "reply": "Petugas kebersihan segera menuju lokasi.",
    "replied_at": "2026-12-14T10:51:28.000000Z",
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
| 404 | Keluhan tidak ada |

## Format error

Semua error berbentuk JSON:

```json
{ "message": "The given data was invalid.", "errors": { "field": ["pesan"] } }
```

`401` token tidak ada / tidak valid · `403` role tidak sesuai · `404` data tidak ditemukan atau bukan milikmu · `409` konflik status · `422` validasi gagal · `429` terlalu banyak percobaan.
