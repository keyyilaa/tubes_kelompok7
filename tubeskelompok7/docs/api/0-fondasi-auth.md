# API Fondasi: Akun dan Token

Register, login, cek akun, dan logout memakai Laravel Sanctum.

Base URL lokal: `http://127.0.0.1:8000/api/v1` · Semua request memakai header `Accept: application/json`.
Endpoint dengan token: `Authorization: Bearer <access_token>` dari `POST /auth/login`.

## Ringkasan

| Method | URL | Akses | Fungsi |
|---|---|---|---|
| `POST` | `/auth/register` | Publik | Daftar akun pengunjung |
| `POST` | `/auth/login` | Publik | Login dan dapatkan token |
| `GET` | `/auth/me` | Bearer token pengunjung (role customer) | Data akun yang sedang login |
| `POST` | `/auth/logout` | Bearer token pengunjung (role customer) | Logout (cabut token yang dipakai) |

## Daftar akun pengunjung

`POST /auth/register`

**Akses:** Publik

Role selalu `customer`; field `role` di body diabaikan.

**Request body**

```json
{
  "name": "Budi Pengunjung",
  "email": "budi@contoh.id",
  "password": "rahasia123",
  "password_confirmation": "rahasia123",
  "device_name": "Postman"
}
```

**Respons sukses — HTTP 201**

```json
{
  "message": "Akun pengunjung berhasil dibuat.",
  "token_type": "Bearer",
  "access_token": "1|AbCdEf...(token)",
  "user": {
    "id": 3,
    "name": "Budi Pengunjung",
    "email": "budi@contoh.id",
    "role": "customer",
    "created_at": "2026-12-14T10:51:27.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 422 | Data kosong, email sudah dipakai, password < 8 karakter atau konfirmasi tidak sama |
| 429 | Lebih dari 10 percobaan per menit |

## Login dan dapatkan token

`POST /auth/login`

**Akses:** Publik

Token admin mendapat ability `admin`, token pengunjung `customer`. Akun contoh admin: `admin@kemambang.id` / `kemambang123`.

**Request body**

```json
{
  "email": "pengunjung@kemambang.id",
  "password": "pengunjung123",
  "device_name": "Postman"
}
```

**Respons sukses — HTTP 200**

```json
{
  "message": "Login API berhasil.",
  "token_type": "Bearer",
  "access_token": "1|AbCdEf...(token)",
  "user": {
    "id": 2,
    "name": "Pengunjung Contoh",
    "email": "pengunjung@kemambang.id",
    "role": "customer",
    "created_at": "2026-12-14T10:50:33.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 422 | Email atau password salah |
| 429 | Lebih dari 10 percobaan per menit |

## Data akun yang sedang login

`GET /auth/me`

**Akses:** Bearer token **pengunjung** (role customer)

**Respons sukses — HTTP 200**

```json
{
  "data": {
    "id": 2,
    "name": "Pengunjung Contoh",
    "email": "pengunjung@kemambang.id",
    "role": "customer",
    "created_at": "2026-12-14T10:50:33.000000Z"
  }
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |

## Logout (cabut token yang dipakai)

`POST /auth/logout`

**Akses:** Bearer token **pengunjung** (role customer)

**Respons sukses — HTTP 200**

```json
{
  "message": "Token aktif telah dicabut."
}
```

**Respons error**

| HTTP | Kapan |
|---|---|
| 401 | Tanpa token atau token tidak valid |

## Format error

Semua error berbentuk JSON:

```json
{ "message": "The given data was invalid.", "errors": { "field": ["pesan"] } }
```

`401` token tidak ada / tidak valid · `403` role tidak sesuai · `404` data tidak ditemukan atau bukan milikmu · `409` konflik status · `422` validasi gagal · `429` terlalu banyak percobaan.
