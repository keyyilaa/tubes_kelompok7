# KemambangGo — Taman Mas Kemambang

Website pemesanan tiket dan layanan pengunjung Taman Mas Kemambang, Purwokerto.
Dibangun dengan Laravel 12, Blade, Tailwind CSS 4, dan Alpine.js, mengikuti desain Figma KemambangGo.

## Pembagian fitur

Kode dibagi menjadi **fondasi** dan **empat fitur**. Tiap fitur hanya *menambah* file baru,
jadi fitur bisa dipasang satu per satu tanpa mengubah file milik fitur lain.

| Bagian | Isi | Catatan |
|---|---|---|
| **0. Fondasi** | Beranda, layout, navbar, footer, login admin, kerangka dashboard, pengaturan umum, gaya (CSS) | Dipasang pertama |
| **1. Penjualan Tiket** | Pesan tiket, pembayaran (QRIS, e-wallet, VA), kode tiket + QR, check-in admin | [docs/fitur/1-penjualan-tiket.md](docs/fitur/1-penjualan-tiket.md) |
| **2. Pelayanan Informasi** | Halaman informasi, fasilitas, pengumuman, kelola informasi | [docs/fitur/2-pelayanan-informasi.md](docs/fitur/2-pelayanan-informasi.md) |
| **3. Keluhan Pelanggan** | Kirim keluhan + foto, pantau status, admin membalas | [docs/fitur/3-keluhan-pelanggan.md](docs/fitur/3-keluhan-pelanggan.md) |
| **4. Peta Denah** | Peta satelit dengan zoom, titik wahana/fasilitas, kelola peta | [docs/fitur/4-peta-denah.md](docs/fitur/4-peta-denah.md) |

### Bagaimana fitur tersambung otomatis

Fondasi mencari file milik fitur di folder-folder berikut, jadi tidak ada file fondasi yang perlu diubah saat fitur ditambahkan:

| Folder | Dimuat oleh | Gunanya |
|---|---|---|
| `routes/fitur/*.php` | `routes/web.php` | URL pengunjung dan admin milik fitur |
| `routes/fitur/api/*.php` | `routes/api.php` | Endpoint REST API fitur (prefix `/api/v1`) |
| `app/Providers/Fitur/*.php` | `AppServiceProvider` | Pengaturan fitur (gateway pembayaran, batas permintaan) |
| `database/seeders/Fitur/*.php` | `DatabaseSeeder` | Data contoh fitur |
| `resources/views/admin/dashboard/statistik/*.blade.php` | Dashboard admin | Kartu angka di baris atas |
| `resources/views/admin/dashboard/panel/*.blade.php` | Dashboard admin | Panel di bawahnya |

Menu navbar, footer, kartu layanan di Beranda, menu admin, dan tombol seperti "Pesan Tiket" hanya tampil
bila route fiturnya ada (`Route::has(...)`). Contoh: sebelum fitur tiket dipasang, tombol "Pesan Tiket" tidak muncul.

**Aturan untuk anggota kelompok:** ubah file milik fiturmu sendiri sesukamu (daftar filenya ada di `docs/fitur/`).
Kalau perlu mengubah file fondasi (misalnya `resources/css/app.css` atau navbar), bicarakan dulu dengan kelompok
karena file itu dipakai semua fitur.

## Menjalankan di komputer sendiri (XAMPP + MySQL)

Kebutuhan: **XAMPP** (untuk MySQL), **PHP 8.2+** (XAMPP versi 8.2 ke atas sudah menyertakannya), **Composer**, dan **Node.js 20+**.

1. Buka **XAMPP Control Panel**, lalu klik **Start** pada **MySQL**.
2. Di terminal VS Code, di folder repo:

```bash
composer install
copy .env.example .env               # Mac/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate --seed           # jawab "yes" bila ditanya membuat database kemambanggo
php artisan storage:link
npm install
npm run build
php artisan serve
```

3. Buka http://127.0.0.1:8000.

Pengaturan database ada di `.env` dan sudah disesuaikan untuk XAMPP bawaan:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kemambanggo
DB_USERNAME=root
DB_PASSWORD=
```

**Setiap kali ada fitur baru masuk** (setelah `git pull`):

```bash
composer dump-autoload
php artisan migrate:fresh --seed     # membuat ulang tabel + data contoh (data lama terhapus)
npm run build
```

**Akun bawaan:** admin `admin@kemambang.id` / `kemambang123`, pengunjung (untuk API) `pengunjung@kemambang.id` / `pengunjung123`. Ganti kata sandinya sebelum dipakai sungguhan.

Masalah umum:
- `SQLSTATE[HY000] [2002]`: MySQL di XAMPP belum dinyalakan.
- `Unknown database 'kemambanggo'`: jalankan `php artisan migrate` dan jawab `yes`, atau buat database di phpMyAdmin.
- `could not find driver`: aktifkan `extension=pdo_mysql` di `php.ini` (XAMPP: tombol **Config** di baris Apache, pilih `php.ini`).
- `Table ... already exists`: jalankan `php artisan migrate:fresh --seed`.
- Tampilan berantakan atau warna tidak muncul: jalankan `npm run build`.

## Pembayaran

Ada dua mode, dan aplikasi memilihnya otomatis:

| Mode | Kapan aktif | Perilaku |
|---|---|---|
| **Simulasi** (default) | `MIDTRANS_SERVER_KEY` kosong | Nomor VA dan QR dibuat lokal, tanpa uang sungguhan. Di halaman bayar ada tombol **"Simulasikan pembayaran berhasil"**. Cocok untuk presentasi. |
| **Midtrans** | `MIDTRANS_SERVER_KEY` diisi | Tagihan dibuat lewat Midtrans Core API. Status dicek ke Midtrans dan diterima lewat webhook. |

Mengaktifkan Midtrans (sandbox):
1. Daftar di https://dashboard.sandbox.midtrans.com, lalu salin **Server Key** dari *Settings → Access Keys*.
2. Isi di `.env`: `MIDTRANS_SERVER_KEY=SB-Mid-server-...` dan `MIDTRANS_PRODUCTION=false`.
3. Di *Settings → Payment → Notification URL*, isi `https://<domain-kamu>/pembayaran-notifikasi`. Untuk komputer lokal, gunakan tunnel seperti ngrok.
4. Aktifkan metode yang dipakai (QRIS, GoPay, ShopeePay, VA bank) di dashboard Midtrans.

Catatan: Midtrans Core API tidak punya jalur langsung untuk OVO, DANA, dan LinkAja, jadi ketiganya dibayar lewat **QRIS** (aplikasinya bisa scan QRIS). VA Mandiri memakai *kode perusahaan + kode bayar* (echannel). Pastikan BSI VA sudah aktif di akun Midtrans kamu.

## REST API (M9)

Website Blade tetap berjalan; API ditambahkan sebagai jalur stateless di `/api/v1` dengan token Laravel Sanctum.
Dua role: **admin** (pengelola) dan **customer** (pengunjung yang mendaftar lewat API).

| Dokumentasi | Isi |
|---|---|
| [docs/api/0-fondasi-auth.md](docs/api/0-fondasi-auth.md) | register, login, me, logout |
| [docs/api/1-penjualan-tiket.md](docs/api/1-penjualan-tiket.md) | pesan tiket, bayar, kode tiket, check-in |
| [docs/api/2-pelayanan-informasi.md](docs/api/2-pelayanan-informasi.md) | informasi taman, pengumuman |
| [docs/api/3-keluhan-pelanggan.md](docs/api/3-keluhan-pelanggan.md) | keluhan dan balasan |
| [docs/api/4-peta-denah.md](docs/api/4-peta-denah.md) | titik peta |

Tiap dokumen memuat method, URL, akses, contoh body, respons sukses, dan respons error.

```bash
php artisan route:list --path=api
```

## Pengujian (M10)

```bash
php artisan test                      # semua tes (website + API)
php artisan test tests/Feature/Api    # hanya API
php artisan test --filter=TiketTest   # hanya tes satu fitur
```

Koleksi Postman per fitur ada di folder `postman/`. Panduan lengkap: [docs/PENGUJIAN-API.md](docs/PENGUJIAN-API.md).

## Deploy (M11)

Vercel (container FrankenPHP) dengan database MySQL Railway. Panduan: [docs/DEPLOY-VERCEL.md](docs/DEPLOY-VERCEL.md).
