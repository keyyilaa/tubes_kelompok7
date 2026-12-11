# KemambangGo — Taman Mas Kemambang

Website pemesanan tiket dan layanan pengunjung Taman Mas Kemambang, Purwokerto.
Dibangun dengan Laravel 12, Blade, Tailwind CSS 4, dan Alpine.js, mengikuti desain Figma KemambangGo.

## Fitur

**Pengunjung**
- Beranda, Informasi Taman (jam buka, harga, fasilitas, aturan, pengumuman, FAQ), dan Peta Denah dengan pencarian.
- Pemesanan tiket: pilih tanggal (7 hari ke depan), jumlah dewasa/anak, data pemesan, dengan kuota harian.
- Pembayaran dengan batas waktu 15 menit:
  - **QRIS**
  - **E-Wallet**: GoPay, OVO, DANA, ShopeePay, LinkAja
  - **Virtual Account**: BCA, BNI, BRI, Mandiri, Permata, BSI
  - Bisa ganti metode, batalkan, cek status (otomatis tiap 5 detik), dan bayar ulang jika kedaluwarsa.
- Kode tiket `KMB-xxxx` beserta QR code setelah lunas.
- Keluhan pelanggan dengan foto; status dan balasan pengelola bisa dipantau.

**Admin** (`/admin`)
- Dashboard: pendapatan, tiket terjual, pengunjung masuk, keluhan baru, grafik 7 hari, transaksi terbaru.
- Tiket: check-in dengan kode (sekali pakai, hanya di tanggal kunjungan), pengaturan harga dan kuota harian.
- Kelola informasi umum, fasilitas, dan pengumuman.
- Kelola keluhan: filter status, balas, dan ubah status.
- Kelola peta denah: tambah, ubah, dan hapus titik lokasi dengan klik di peta.

## Menjalankan di komputer sendiri (XAMPP + MySQL)

Kebutuhan: **XAMPP** (untuk MySQL), **PHP 8.2+** (XAMPP versi 8.2 ke atas sudah menyertakannya), **Composer**, dan **Node.js 20+**.

1. Buka **XAMPP Control Panel**, lalu klik **Start** pada **MySQL** (dan **Apache** bila ingin membuka phpMyAdmin).
2. Buka http://localhost/phpmyadmin, klik **New**, buat database bernama **`kemambanggo`** (collation `utf8mb4_unicode_ci`).
3. Di terminal VS Code:

```bash
cd tubeskelompok7
composer install
copy .env.example .env               # Mac/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

4. Buka http://127.0.0.1:8000.

Pengaturan database ada di `.env` dan sudah disesuaikan untuk XAMPP bawaan:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kemambanggo
DB_USERNAME=root
DB_PASSWORD=
```

Kalau MySQL XAMPP kamu memakai kata sandi atau port lain, ubah `DB_PASSWORD` atau `DB_PORT`. Untuk mengisi ulang data contoh dari awal: `php artisan migrate:fresh --seed` (semua data akan terhapus).

Untuk pengembangan, ganti dua perintah terakhir dengan `composer run dev` (server dan Vite jalan bersama).

**Akun admin bawaan:** `admin@kemambang.id` / `kemambang123`. Ganti kata sandinya sebelum dipakai sungguhan.

Data contoh dari seeder: tiket `KMB-4821` untuk hari ini (bisa dicoba di halaman check-in), 5 keluhan, 3 pengumuman, 5 titik peta, dan penjualan 7 hari terakhir.

Masalah umum:
- `SQLSTATE[HY000] [2002]`: MySQL di XAMPP belum dinyalakan.
- `Unknown database 'kemambanggo'`: database belum dibuat di phpMyAdmin.
- `could not find driver`: aktifkan `extension=pdo_mysql` di `php.ini` (XAMPP: tombol **Config** di baris Apache, pilih `php.ini`).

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

## Tes

```bash
php artisan test
```

## Struktur penting

| Lokasi | Isi |
|---|---|
| `routes/web.php` | Semua URL pengunjung dan admin |
| `app/Http/Controllers` | Controller pengunjung; `Admin/` untuk panel admin |
| `app/Services/Payment` | Daftar metode bayar, gateway simulasi, dan gateway Midtrans |
| `app/Models` | `TicketOrder`, `Complaint`, `Announcement`, `MapPoint`, `Setting` |
| `resources/views` | Tampilan Blade (`pages`, `tickets`, `payment`, `complaints`, `admin`, `components`) |
| `resources/css/app.css` | Warna, font, dan komponen gaya sesuai desain |
| `public/images` | Foto-foto taman |
