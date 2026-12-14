# Deploy ke Vercel + MySQL Railway (Milestone M11)

```
GitHub repo ──push──▶ Vercel (container Laravel + FrankenPHP) ──TCP──▶ Railway MySQL
```

Container Vercel **tidak menyimpan file** (stateless). Karena itu database, sesi login, dan cache disimpan di MySQL Railway.

## File deploy

| File | Gunanya |
|---|---|
| `Dockerfile.vercel` | 3 tahap: `composer install --no-dev` → build tampilan dengan Vite → FrankenPHP + ekstensi MySQL |
| `Caddyfile` | FrankenPHP mendengarkan port dari variabel `PORT` dan melayani folder `public/` |
| `vercel.json` | Memberi tahu Vercel bahwa proyek ini berupa container |
| `.dockerignore` | File yang tidak ikut ke image (`.env`, `vendor`, `node_modules`, tes, Postman) |
| `.env.vercel.example` | Template environment variable production (tanpa password asli) |

Berbeda dari contoh di modul, `Dockerfile.vercel` di sini juga menjalankan `npm run build`. Tanpa langkah itu, CSS dan JavaScript website tidak ikut ke server.

## 1. Database MySQL di Railway

1. Buat akun di https://railway.com, lalu **New Project → Database → MySQL**.
2. Buka service MySQL → **Settings → Networking → Public Networking / TCP Proxy**, lalu aktifkan.
3. Catat **host** proxy (misalnya `xxx.proxy.rlwy.net`), **port**, **database** (`railway`), **username** (`root`), dan **password** (tab **Variables**).

## 2. Migrasi ke database Railway dari laptop

Di terminal VS Code (PowerShell), **jangan** simpan password ke file:

```powershell
$env:DB_CONNECTION="mysql"
$env:DB_HOST="xxx.proxy.rlwy.net"
$env:DB_PORT="12345"
$env:DB_DATABASE="railway"
$env:DB_USERNAME="root"
$env:DB_PASSWORD="PASSWORD_RAILWAY"
php artisan migrate --force
php artisan db:seed --force
```

Tutup terminal setelah selesai agar variabel sementara hilang. Jangan menjalankan `migrate:fresh` ke database Railway yang sudah berisi data penting.

## 3. Environment variable di Vercel

Buat `APP_KEY` dengan `php artisan key:generate --show`, lalu isi semua variabel dari `.env.vercel.example` di
**Vercel → Project → Settings → Environment Variables**:

| Variable | Nilai |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | hasil `key:generate --show` |
| `APP_URL` | `https://nama-project.vercel.app` |
| `LOG_CHANNEL` | `stderr` (log tampil di Vercel) |
| `DB_HOST` / `DB_PORT` | host dan port TCP Proxy Railway |
| `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | dari Railway |
| `SESSION_DRIVER` / `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `MIDTRANS_SERVER_KEY` | kosong = pembayaran simulasi |

## 4. Deploy

1. Push branch ke GitHub.
2. **Vercel → Add New → Project → Import** repository kelompok.
3. Framework Preset: **Container** (otomatis terbaca dari `vercel.json` / `Dockerfile.vercel`).
4. Isi Environment Variables, lalu **Deploy** dan pantau **Build Logs**.
5. Setelah berhasil, buka URL `*.vercel.app`.

Alternatif lewat CLI:

```bash
npm install -g vercel
vercel login
vercel link
vercel
vercel --prod
```

## 5. Uji production

- `https://NAMA-PROJECT.vercel.app/up` → 200
- Beranda tampil dengan gaya lengkap, dan login admin di `/admin` berhasil.
- `GET /api/v1/tickets/availability` → 200
- Di Postman, pilih environment **KemambangGo Vercel** (ganti `base_url`), lalu jalankan koleksi 00–04.
- Pesan tiket lewat API, lalu pastikan pesanan muncul di dashboard admin website: website dan API memakai database yang sama.

## 6. Masalah umum

| Gejala | Kemungkinan | Solusi |
|---|---|---|
| 500 / `No application encryption key` | `APP_KEY` belum diisi | Tambahkan `APP_KEY` lalu redeploy |
| `SQLSTATE[HY000] [2002]` / connection refused | Host/port salah atau TCP Proxy belum aktif | Cek Railway Networking dan variabel `DB_*` |
| `could not find driver` | `pdo_mysql` belum terpasang | Pastikan `install-php-extensions pdo_mysql` ada di `Dockerfile.vercel` |
| Website tanpa gaya (CSS tidak muncul) | Tahap build Vite gagal | Cek Build Logs bagian `npm run build` |
| Peringatan "mixed content" / aset http | Proxy tidak dipercaya | Sudah ditangani `trustProxies(at: '*')` di `bootstrap/app.php` |
| Login admin hilang setelah reload | Sesi memakai file | `SESSION_DRIVER=database` |
| Foto keluhan hilang setelah beberapa waktu | Container tidak menyimpan file | Wajar untuk demo; untuk permanen pakai object storage (mis. Vercel Blob / S3) |
| 401 di API | Token tidak dikirim / salah | Header `Authorization: Bearer <token>` |
| 403 di API | Role tidak sesuai | Login dengan akun yang benar (admin / pengunjung) |
| 409 di API | Urutan status salah | Lihat aturan di `docs/api/` |

## Batas layanan gratis

Vercel Hobby untuk proyek personal / non-komersial, dan Railway Free memakai kredit bulanan (service bisa berhenti bila kredit habis).
Periksa dokumentasi resmi keduanya karena kuota dapat berubah.
