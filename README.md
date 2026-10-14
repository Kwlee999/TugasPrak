# PRAK-002-APP — Website Profil & Modul Berita GrabMerchant

Website profil + modul berita dinamis berbasis **Laravel 13** untuk menampilkan layanan Sales GrabMerchant (Iklan Gambar, Iklan Pencarian, fitur GrabMerchant). Tampilan terinspirasi editorial (Newsreader + Instrument Sans, palette paper/ink) dengan Tailwind CSS 4 + Bootstrap 5 via Vite.

## Fitur

- **Beranda** (`/`) — hero + CTA ke berita merchant
- **Profil** (`/profil`) & **Proyek** (`/proyek`) — halaman statis
- **Modul Berita** — dinamis dari database:
  - `GET /berita` — daftar berita, paginasi 6/card, empty state
  - `GET /berita/{slug}` — detail berita (judul, kategori, penulis, tanggal, gambar, isi)
  - **Lightbox foto**: klik gambar di halaman baca untuk memperbesar — zoom (scroll / tombol +/−), drag untuk geser, reset, tutup via klik backdrop / tombol × / Esc, double-click reset

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.3, Laravel 13.17 |
| Frontend | Vite 8, Tailwind CSS 4 (`@tailwindcss/vite`), Bootstrap 5.3, Vanilla JS (lightbox) |
| Database | SQLite (default, `database/database.sqlite`) — mudah ganti ke MySQL |
| Tools | Composer, npm, Laravel Pint, PHPUnit 12 |

## Struktur Proyek

```
prak-002-app/
├── app/
│   ├── Http/Controllers/BeritaController.php  # index(), show(slug)
│   └── Models/Berita.php
├── database/
│   ├── migrations/2026_10_14_084329_create_beritas_table.php
│   └── seeders/BeritaSeeder.php              # 3 berita contoh
├── public/image/                             # berita1.jpg, berita2.jpg, ...
├── resources/
│   ├── css/app.css                           # Tailwind + Bootstrap + custom theme
│   ├── js/app.js
│   └── views/
│       ├── layouts/app.blade.php
│       ├── partials/header.blade.php, footer.blade.php
│       ├── pages/beranda, profil, proyek.blade.php
│       └── berita/index.blade.php, show.blade.php  # show = lightbox
├── routes/web.php
├── vite.config.js
└── composer.json / package.json
```

## Persyaratan

- PHP >= 8.3, ekstensi umum Laravel (openssl, pdo, mbstring, etc.)
- Composer 2.x
- Node.js >= 18 & npm

## Instalasi

```bash
# 1. Clone & masuk direktori
git clone <repo-url> prak-002-app
cd prak-002-app

# 2. Install dependency
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Database (SQLite default — sudah ada .env.example)
#    Pastikan file SQLite ada:
touch database/database.sqlite
#    Atau untuk MySQL, sesuaikan DB_* di .env

# 5. Migrasi + seed
php artisan migrate --seed
# atau hanya seeder berita:
php artisan db:seed --class=BeritaSeeder

# 6. Build assets & jalankan dev server
npm run build          # production build
# atau untuk development (HMR):
npm run dev            # terminal 1
php artisan serve      # terminal 2 → http://127.0.0.1:8000
# alternatif (butuh concurrently):
composer dev           # jalankan Vite + server sekaligus (jika script tersedia)
```

## Perintah Penting

| Perintah | Kegunaan |
|---|---|
| `php artisan serve` | Server dev Laravel |
| `npm run dev` | Vite HMR |
| `npm run build` | Build produksi |
| `php artisan migrate` | Jalankan migrasi |
| `php artisan migrate:fresh --seed` | Reset DB + seed ulang |
| `php artisan db:seed --class=BeritaSeeder` | Seed berita saja |
| `composer test` / `php artisan test` | Jalankan test |
| `vendor/bin/pint` | Format code |

## Routing

| Method | URI | Name | Handler |
|---|---|---|---|
| GET | `/` | `beranda` | `view('pages.beranda')` |
| GET | `/profil` | `profil` | `view('pages.profil')` |
| GET | `/proyek` | `proyek` | `view('pages.proyek')` |
| GET | `/berita` | `berita.index` | `BeritaController@index` |
| GET | `/berita/{slug}` | `berita.show` | `BeritaController@show` |

## Database

**Tabel `beritas`**

| Kolom | Tipe | Ket. |
|---|---|---|
| id | bigint PK | auto |
| judul | varchar | |
| slug | varchar unique | `Str::slug(judul)` |
| isi | text | `white-space: pre-wrap` di view |
| gambar | varchar | nama file di `public/image/` |
| kategori | varchar | e.g. GrabMerchant / GrabAds |
| penulis | varchar | |
| created_at / updated_at | timestamps | |

**Seeder** (`BeritaSeeder`) mengisi 3 data contoh (Iklan Gambar, Iklan Pencarian, Fitur Baru GrabMerchant) dengan truncate aman.

## Modul Berita — Lightbox

Di `resources/views/berita/show.blade.php`:

- `cursor: zoom-in` + hint "Klik foto untuk memperbesar & adjust"
- Overlay `position: fixed` dengan backdrop `rgba(15,15,15,.92)`
- Kontrol: `+` / `−` (scale ±0.2, clamp 0.5–4×), `Reset`, scroll wheel zoom, drag (mouse + touch), double-click reset, close via backdrop / × / `Esc`, `overflow: hidden` saat terbuka

Tidak ada dependensi JS tambahan — pure vanilla, scoped dengan IIFE.

## Kustomisasi

- **Gambar berita**: taruh file di `public/image/` dan isi kolom `gambar` dengan namanya. `onerror="display:none"` sebagai fallback.
- **Tema**: variabel CSS di `resources/css/app.css` (`--paper`, `--ink`, `--line`, dll.).
- **Pagination**: `Berita::latest()->paginate(6)` — ubah angka untuk jumlah per halaman.

## Deployment

```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan migrate --force
```

Pastikan `APP_ENV=production`, `APP_DEBUG=false`, dan `storage/` + `bootstrap/cache/` writable.

## Lisensi

MIT — Laravel framework. Kode aplikasi bebas digunakan untuk keperluan praktikum.
