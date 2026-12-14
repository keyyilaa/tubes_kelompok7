# Fitur 3: Keluhan Pelanggan

Pengunjung mengirim keluhan atau saran (kategori, lokasi, deskripsi, foto opsional) lalu bisa memantau status dan balasan pengelola. Pengelola memfilter keluhan menurut status, membalas, dan mengubah statusnya (baru, diproses, selesai).

## Halaman

| URL | Isi |
|---|---|
| `/keluhan` | Form keluhan + daftar keluhan terbaru |
| `/admin/keluhan` | Kelola dan balas keluhan |

## File milik fitur ini

Semua file di bawah ini milik fitur Keluhan Pelanggan. Silakan ubah sesuai kebutuhan fiturmu.
Fitur ini tidak mengubah file fondasi maupun file fitur lain.
Endpoint REST API, tes API, dan koleksi Postman fitur ini ditambahkan di tahap M9–M10 (lihat `docs/api/`).

| File | Gunanya |
|---|---|
| `app/Http/Controllers/Admin/ComplaintAdminController.php` | Controller panel admin |
| `app/Http/Controllers/ComplaintController.php` | Controller halaman pengunjung |
| `app/Http/Requests/Keluhan/KeluhanRequest.php` | Aturan validasi (dipakai website dan API) |
| `app/Http/Requests/Keluhan/TanggapanKeluhanRequest.php` | Aturan validasi (dipakai website dan API) |
| `app/Models/Complaint.php` | Model tabel database |
| `app/Providers/Fitur/KeluhanServiceProvider.php` | Pengaturan fitur, didaftarkan otomatis |
| `database/migrations/2026_12_11_000004_create_complaints_table.php` | Struktur tabel |
| `database/seeders/Fitur/KeluhanSeeder.php` | Data contoh |
| `resources/views/admin/complaints.blade.php` | Tampilan panel admin |
| `resources/views/admin/dashboard/panel/03-keluhan.blade.php` | Panel di dashboard admin |
| `resources/views/admin/dashboard/statistik/03-keluhan.blade.php` | Kartu angka di dashboard admin |
| `resources/views/complaints/create.blade.php` | Tampilan pengunjung |
| `routes/fitur/keluhan.php` | URL fitur (pengunjung dan admin) |
| `tests/Feature/KeluhanTest.php` | Tes otomatis |
| `docs/fitur/3-keluhan-pelanggan.md` | Dokumentasi ini |

Tabel database: `complaints`.

## Mencoba fitur ini

```bash
composer dump-autoload
php artisan migrate:fresh --seed
npm run build
php artisan serve
php artisan test --filter=KeluhanTest
```

## Catatan

- Foto keluhan disimpan di `storage/app/public`; pastikan sudah menjalankan `php artisan storage:link`.
- Saran lokasi di form keluhan diambil dari titik Peta Denah bila fitur Peta sudah terpasang.
- Jumlah keluhan baru tampil di menu admin, ikon lonceng, dan dashboard (`admin/dashboard/*/03-keluhan.blade.php`).
