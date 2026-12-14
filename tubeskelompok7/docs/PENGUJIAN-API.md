# Pengujian REST API (Milestone M10)

Pengujian dilakukan dua cara: **otomatis** dengan Laravel Feature Test, dan **manual** dengan Postman (atau cURL).
Keduanya mencakup skenario positif dan negatif: 401, 403, 404, 409, 422.

## 1. Feature Test otomatis

```bash
php artisan test                                  # semua tes (website + API)
php artisan test tests/Feature/Api                # hanya API
php artisan test --filter=TiketApiTest            # satu fitur
```

| File | Fitur | Yang diuji |
|---|---|---|
| `tests/Feature/Api/AuthApiTest.php` | Fondasi | register, login, token ability, password salah, me tanpa token, logout |
| `tests/Feature/Api/TiketApiTest.php` | 1. Penjualan Tiket | pesan → bayar → kode tiket, harga dihitung server, kuota, tanggal, 401/403/404/409/422, check-in sekali |
| `tests/Feature/Api/InformasiApiTest.php` | 2. Pelayanan Informasi | info publik, pengumuman aktif saja, ubah info, CRUD pengumuman, akses ditolak |
| `tests/Feature/Api/KeluhanApiTest.php` | 3. Keluhan Pelanggan | kirim keluhan + foto, hanya melihat milik sendiri, status hanya maju (409) |
| `tests/Feature/Api/PetaApiTest.php` | 4. Peta Denah | filter, CRUD titik, posisi 0–100, akses ditolak |

Tes memakai `RefreshDatabase` (SQLite in-memory dari `phpunit.xml`), jadi tidak mengubah database XAMPP.

## 2. Postman

File ada di folder `postman/`:

| File | Isi |
|---|---|
| `KemambangGo-Lokal.postman_environment.json` | `base_url` = `http://127.0.0.1:8000/api/v1`, akun contoh, tempat menyimpan token |
| `KemambangGo-Vercel.postman_environment.json` | sama, untuk URL production Vercel (ganti `NAMA-PROJECT`) |
| `00-Fondasi-Auth.postman_collection.json` | register, login, me, logout + negatif |
| `01-Penjualan-Tiket.postman_collection.json` | alur pesan sampai check-in + negatif |
| `02-Pelayanan-Informasi.postman_collection.json` | info dan pengumuman + negatif |
| `03-Keluhan-Pelanggan.postman_collection.json` | keluhan dan balasan admin + negatif |
| `04-Peta-Denah.postman_collection.json` | titik peta + negatif |

Langkah:
1. Jalankan aplikasi: `php artisan migrate:fresh --seed` lalu `php artisan serve`.
2. Di Postman: **Import** → pilih semua file di folder `postman/`.
3. Pilih environment **KemambangGo Lokal** di pojok kanan atas.
4. Buka sebuah koleksi → **Run** (Collection Runner) → **Run**. Folder "0. Persiapan: login" mengisi `customer_token` dan `admin_token` otomatis.

Setiap request punya skrip di tab **Tests** yang mengecek status code dan isi respons, misalnya:

```javascript
const json = pm.response.json();
pm.test('Status 201', () => pm.response.to.have.status(201));
pm.environment.set('ticket_public_id', json.data.public_id);
```

Menjalankan semua koleksi dari terminal (opsional, butuh Node.js):

```bash
npx newman run postman/01-Penjualan-Tiket.postman_collection.json -e postman/KemambangGo-Lokal.postman_environment.json
```

Catatan:
- Login dan register dibatasi 10 kali per menit per email. Bila mendapat 429, tunggu satu menit.
- Simulasi pembayaran hanya ada bila `MIDTRANS_SERVER_KEY` kosong.
- Untuk menguji upload foto keluhan, ubah body request "Kirim keluhan" ke **form-data** dan tambahkan field bertipe File bernama `photo`.

## 3. cURL

```bash
curl -H "Accept: application/json" "http://127.0.0.1:8000/api/v1/tickets/availability"
```
```bash
curl -X POST "http://127.0.0.1:8000/api/v1/auth/login" -H "Accept: application/json" -H "Content-Type: application/json" -d '{"email":"pengunjung@kemambang.id","password":"pengunjung123","device_name":"curl"}'
```
```bash
curl "http://127.0.0.1:8000/api/v1/tickets" -H "Accept: application/json" -H "Authorization: Bearer TOKEN_ANDA"
```

Di PowerShell Windows, pakai `curl.exe` dan tanda kutip ganda yang di-escape, atau gunakan Git Bash.

## 4. Checklist pengujian

| Area | Checklist | Dibuktikan oleh |
|---|---|---|
| Routing | Semua `/api/v1` muncul di `php artisan route:list --path=api` | — |
| Public API | Ketersediaan tiket, metode bayar, info, pengumuman, peta tanpa token | Postman folder "Publik" |
| Authentication | Login token, me, logout | `AuthApiTest`, koleksi 00 |
| Authorization | Pengunjung ditolak di API admin dan sebaliknya (403) | folder "Negatif" tiap koleksi |
| Validation | Payload salah → 422 JSON | folder "Negatif" tiap koleksi |
| Business logic | Harga dihitung server, kuota, check-in sekali, status keluhan hanya maju | `TiketApiTest`, `KeluhanApiTest` |
| Regression | Website Blade tetap berjalan | `FondasiTest`, `TiketTest`, dst. |
| Automation | `php artisan test` lulus | — |
