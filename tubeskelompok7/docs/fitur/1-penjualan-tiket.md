# Fitur 1: Penjualan Tiket

Pengunjung memesan tiket (tanggal, jumlah dewasa/anak, data pemesan), membayar dengan QRIS, e-wallet (GoPay, OVO, DANA, ShopeePay, LinkAja), atau virtual account (BCA, BNI, BRI, Mandiri, Permata, BSI), lalu mendapat kode tiket `KMB-xxxx` dengan QR. Pengelola melakukan check-in di gerbang serta mengatur harga dan kuota harian.

## Halaman

| URL | Isi |
|---|---|
| `/tiket` | Form pemesanan |
| `/pembayaran/{pesanan}/metode` | Pilih metode bayar |
| `/pembayaran/{pesanan}` | Halaman bayar QRIS / e-wallet / VA |
| `/tiket/{pesanan}` | Kode tiket + QR |
| `/admin/tiket` | Check-in dan pengaturan harga/kuota |

## File milik fitur ini

Semua file di bawah ini milik fitur Penjualan Tiket. Silakan ubah sesuai kebutuhan fiturmu.
Fitur ini tidak mengubah file fondasi maupun file fitur lain.
Endpoint REST API, tes API, dan koleksi Postman fitur ini ditambahkan di tahap M9–M10 (lihat `docs/api/`).

| File | Gunanya |
|---|---|
| `app/Http/Controllers/Admin/TicketAdminController.php` | Controller panel admin |
| `app/Http/Controllers/PaymentController.php` | Controller halaman pengunjung |
| `app/Http/Controllers/TicketController.php` | Controller halaman pengunjung |
| `app/Http/Requests/Tiket/PengaturanTiketRequest.php` | Aturan validasi (dipakai website dan API) |
| `app/Http/Requests/Tiket/PesanTiketRequest.php` | Aturan validasi (dipakai website dan API) |
| `app/Models/TicketOrder.php` | Model tabel database |
| `app/Providers/Fitur/TiketServiceProvider.php` | Pengaturan fitur, didaftarkan otomatis |
| `app/Services/Payment/MidtransGateway.php` | Metode bayar dan gateway (simulasi / Midtrans) |
| `app/Services/Payment/PaymentGateway.php` | Metode bayar dan gateway (simulasi / Midtrans) |
| `app/Services/Payment/PaymentMethods.php` | Metode bayar dan gateway (simulasi / Midtrans) |
| `app/Services/Payment/SimulatorGateway.php` | Metode bayar dan gateway (simulasi / Midtrans) |
| `app/Services/Tiket/PemesananTiket.php` | Aturan bisnis tiket (dipakai website dan API) |
| `app/Support/Qr.php` | Pembuat kode QR |
| `database/migrations/2026_12_11_000002_create_ticket_orders_table.php` | Struktur tabel |
| `database/seeders/Fitur/TiketSeeder.php` | Data contoh |
| `resources/views/admin/dashboard/panel/01-tiket.blade.php` | Panel di dashboard admin |
| `resources/views/admin/dashboard/statistik/01-tiket.blade.php` | Kartu angka di dashboard admin |
| `resources/views/admin/tickets.blade.php` | Tampilan panel admin |
| `resources/views/components/summary.blade.php` | Komponen tampilan |
| `resources/views/payment/ewallet.blade.php` | Tampilan pengunjung |
| `resources/views/payment/expired.blade.php` | Tampilan pengunjung |
| `resources/views/payment/methods.blade.php` | Tampilan pengunjung |
| `resources/views/payment/partials/actions.blade.php` | Tampilan pengunjung |
| `resources/views/payment/partials/check.blade.php` | Tampilan pengunjung |
| `resources/views/payment/partials/countdown.blade.php` | Tampilan pengunjung |
| `resources/views/payment/partials/qr-card.blade.php` | Tampilan pengunjung |
| `resources/views/payment/partials/steps.blade.php` | Tampilan pengunjung |
| `resources/views/payment/qris.blade.php` | Tampilan pengunjung |
| `resources/views/payment/va.blade.php` | Tampilan pengunjung |
| `resources/views/tickets/create.blade.php` | Tampilan pengunjung |
| `resources/views/tickets/show.blade.php` | Tampilan pengunjung |
| `routes/fitur/tiket.php` | URL fitur (pengunjung dan admin) |
| `tests/Feature/TiketTest.php` | Tes otomatis |
| `tests/Unit/MidtransSignatureTest.php` | Tes otomatis |
| `docs/fitur/1-penjualan-tiket.md` | Dokumentasi ini |

Tabel database: `ticket_orders`.

## Mencoba fitur ini

```bash
composer dump-autoload
php artisan migrate:fresh --seed
npm run build
php artisan serve
php artisan test --filter=TiketTest
```

## Catatan

- Pembayaran berjalan dalam **mode simulasi** selama `MIDTRANS_SERVER_KEY` di `.env` kosong. Lihat bagian *Pembayaran* di README.
- Library QR (`chillerlan/php-qrcode`) sudah ada di `composer.json` fondasi, jadi tidak perlu `composer require` lagi.
- Harga tiket disimpan di tabel `settings` milik fondasi (`Setting::price()`), karena Beranda dan halaman Informasi juga menampilkannya.
- Menambah kartu ke dashboard admin cukup lewat `resources/views/admin/dashboard/statistik/01-tiket.blade.php` dan `panel/01-tiket.blade.php`.
