# Fitur 4: Peta Denah

Peta satelit taman dengan zoom dan geser, titik wahana dan fasilitas, pencarian, serta filter kategori. Pengelola menambah, memindahkan, mengubah, dan menghapus titik dengan klik di peta.

## Halaman

| URL | Isi |
|---|---|
| `/peta` | Peta denah untuk pengunjung |
| `/admin/peta` | Kelola titik di peta |

## File milik fitur ini

Semua file di bawah ini milik fitur Peta Denah. Silakan ubah sesuai kebutuhan fiturmu.
Fitur ini tidak mengubah file fondasi maupun file fitur lain.
Endpoint REST API, tes API, dan koleksi Postman fitur ini ditambahkan di tahap M9–M10 (lihat `docs/api/`).

| File | Gunanya |
|---|---|
| `app/Http/Controllers/Admin/MapAdminController.php` | Controller panel admin |
| `app/Http/Controllers/MapController.php` | Controller halaman pengunjung |
| `app/Http/Requests/Peta/TitikPetaRequest.php` | Aturan validasi (dipakai website dan API) |
| `app/Models/MapPoint.php` | Model tabel database |
| `database/migrations/2026_12_11_000005_create_map_points_table.php` | Struktur tabel |
| `database/seeders/Fitur/PetaSeeder.php` | Data contoh |
| `public/images/peta-kemambang.jpg` | Gambar |
| `resources/views/admin/map.blade.php` | Tampilan panel admin |
| `resources/views/components/map-pin.blade.php` | Komponen tampilan |
| `resources/views/components/park-map.blade.php` | Komponen tampilan |
| `resources/views/pages/map.blade.php` | Tampilan pengunjung |
| `routes/fitur/peta.php` | URL fitur (pengunjung dan admin) |
| `tests/Feature/PetaTest.php` | Tes otomatis |
| `docs/fitur/4-peta-denah.md` | Dokumentasi ini |

Tabel database: `map_points`.

## Mencoba fitur ini

```bash
composer dump-autoload
php artisan migrate:fresh --seed
npm run build
php artisan serve
php artisan test --filter=PetaTest
```

## Catatan

- Posisi titik disimpan dalam persen (`x`, `y` 0–100) terhadap gambar peta, jadi tetap pas di layar besar maupun HP.
- Gambar peta ada di `public/images/peta-kemambang.jpg`.
