# Fitur 2: Pelayanan Informasi

Halaman informasi taman: jam buka, harga tiket, fasilitas, aturan kunjungan, pengumuman, dan FAQ. Pengelola mengubah jam buka, alamat, daftar fasilitas, serta menambah, mengubah, dan menghapus pengumuman.

## Halaman

| URL | Isi |
|---|---|
| `/informasi` | Informasi taman untuk pengunjung |
| `/admin/informasi` | Kelola informasi umum, fasilitas, dan pengumuman |

## File milik fitur ini

Semua file di bawah ini milik fitur Pelayanan Informasi. Silakan ubah sesuai kebutuhan fiturmu.
Fitur ini tidak mengubah file fondasi maupun file fitur lain.
Endpoint REST API, tes API, dan koleksi Postman fitur ini ditambahkan di tahap M9–M10 (lihat `docs/api/`).

| File | Gunanya |
|---|---|
| `app/Http/Controllers/Admin/InfoAdminController.php` | Controller panel admin |
| `app/Http/Controllers/InfoController.php` | Controller halaman pengunjung |
| `app/Http/Requests/Informasi/InfoUmumRequest.php` | Aturan validasi (dipakai website dan API) |
| `app/Http/Requests/Informasi/PengumumanRequest.php` | Aturan validasi (dipakai website dan API) |
| `app/Models/Announcement.php` | Model tabel database |
| `database/migrations/2026_12_11_000003_create_announcements_table.php` | Struktur tabel |
| `database/seeders/Fitur/InformasiSeeder.php` | Data contoh |
| `resources/views/admin/info.blade.php` | Tampilan panel admin |
| `resources/views/pages/info.blade.php` | Tampilan pengunjung |
| `routes/fitur/informasi.php` | URL fitur (pengunjung dan admin) |
| `tests/Feature/InformasiTest.php` | Tes otomatis |
| `docs/fitur/2-pelayanan-informasi.md` | Dokumentasi ini |

Tabel database: `announcements`.

## Mencoba fitur ini

```bash
composer dump-autoload
php artisan migrate:fresh --seed
npm run build
php artisan serve
php artisan test --filter=InformasiTest
```

## Catatan

- Jam buka, alamat, dan fasilitas disimpan di tabel `settings` milik fondasi (`Setting::get(...)`), karena Beranda dan footer juga menampilkannya.
- Chip fasilitas menautkan ke Peta Denah hanya bila fitur Peta sudah terpasang.
