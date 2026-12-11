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

## Menjalankan di komputer sendiri

Kebutuhan: PHP 8.2+, Composer, Node.js 20+.

```bash
cd tubeskelompok7
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # Windows: buat file kosong database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000. Untuk pengembangan, ganti dua perintah terakhir dengan `composer run dev` (server dan Vite jalan bersama).

**Akun admin bawaan:** `admin@kemambang.id` / `kemambang123`. Ganti kata sandinya sebelum dipakai sungguhan.

Data contoh dari seeder: tiket `KMB-4821` untuk hari ini (bisa dicoba di halaman check-in), 5 keluhan, 3 pengumuman, 5 titik peta, dan penjualan 7 hari terakhir.

Mau pakai MySQL? Ubah `DB_CONNECTION=mysql` beserta `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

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
