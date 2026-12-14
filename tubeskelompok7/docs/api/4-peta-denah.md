# API Fitur 4: Peta Denah

Titik wahana dan fasilitas di peta taman.

Base URL lokal: `http://127.0.0.1:8000/api/v1` · Semua request memakai header `Accept: application/json`.
Endpoint dengan token: `Authorization: Bearer <access_token>` dari `POST /auth/login`.

## Ringkasan

| Method | URL | Akses | Fungsi |
|---|---|---|---|
| `GET` | `/map-points?category=&q=` | Publik | Titik di peta |
| `POST` | `/admin/map-points` | Bearer token admin | Tambah titik |
| `GET` | `/map-points/{id}` | Publik | Detail titik |
| `PUT` | `/admin/map-points/{id}` | Bearer token admin | Ubah / pindahkan titik |
| `DELETE` | `/admin/map-points/{id}` | Bearer token admin | Hapus titik |

## Titik di peta

`GET /map-points?category=&q=`

**Akses:** Publik

`meta.map_image` adalah gambar peta; `x` dan `y` posisi titik dalam persen (0–100) dari gambar.

**Respons sukses — HTTP 200**

```json
{
  "data": [
    {
      "id": 1,
      "name": "Loket Tiket",
      "label": "Loket Tiket",
      "category": "fasilitas",
      "category_name": "Fasilitas",
      "icon": "ticket",
      "note": "Pintu masuk · 40 m",
      "x": 51,
      "y": 92
    },
    "…"
  ],
  "meta": {
    "map_image": "http://127.0.0.1:8000/images/peta-kemambang.jpg",
    "categories": {
      "wahana": "Wahana",
      "fasilitas": "Fasilitas"
    },
    "icons": {
      "ticket": "Tiket",
      "camera": "Kamera",
      "pin": "Pin",
      "info": "Info",
      "parking": "Parkir"
    }
  }
}
```

## Tambah titik

`POST /admin/map-points`

**Akses:** Bearer token **admin**

`category`: `wahana` / `fasilitas`. `icon`: `ticket`, `camera`, `pin`, `info`, `parking`.

**Request body**

```json
{
  "name": "Kantin Apung",
  "label": "Kantin",
  "category": "fasilitas",
  "icon": "pin",
  "note": "Dekat danau",
  "x": 42.5,
  "y": 61
}
```

**Respons sukses — HTTP 201**

```json
{
  "data": {
    "id": 6,
    "name": "Kantin Apung",
    "label": "Kantin",
    "category": "fasilitas",
    "category_name": "Fasilitas",
    "icon": "pin",
    "note": "Dekat danau",
    "x": 42.5,
    "y": 61
  },
  "message": "Titik lokasi ditambahkan."
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 422 | Nama kosong, kategori / ikon tidak dikenal, posisi di luar 0–100 |

## Detail titik

`GET /map-points/{id}`

**Akses:** Publik

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "id": 6,
    "name": "Kantin Apung",
    "label": "Kantin",
    "category": "fasilitas",
    "category_name": "Fasilitas",
    "icon": "pin",
    "note": "Dekat danau",
    "x": 42.5,
    "y": 61
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 404 | Titik tidak ada |

## Ubah / pindahkan titik

`PUT /admin/map-points/{id}`

**Akses:** Bearer token **admin**

**Request body**

```json
{
  "name": "Kantin Apung",
  "label": "Kantin",
  "category": "fasilitas",
  "icon": "pin",
  "note": "Sisi utara danau",
  "x": 45,
  "y": 58
}
```

**Respons sukses — HTTP 200**

```json
{
  "message": "Titik lokasi diperbarui.",
  "data": {
    "id": 6,
    "name": "Kantin Apung",
    "label": "Kantin",
    "category": "fasilitas",
    "category_name": "Fasilitas",
    "icon": "pin",
    "note": "Sisi utara danau",
    "x": 45,
    "y": 58
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 404 | Titik tidak ada |
| 422 | Data tidak valid |

## Hapus titik

`DELETE /admin/map-points/{id}`

**Akses:** Bearer token **admin**

**Respons sukses — HTTP 200**

```json
{
  "message": "Titik lokasi dihapus."
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |
| 403 | Token pengunjung dipakai di endpoint admin |
| 404 | Titik tidak ada |

## Format error

Semua error berbentuk JSON:

```json
{ "message": "The given data was invalid.", "errors": { "field": ["pesan"] } }
```

`401` token tidak ada / tidak valid · `403` role tidak sesuai · `404` data tidak ditemukan atau bukan milikmu · `409` konflik status · `422` validasi gagal · `429` terlalu banyak percobaan.
