# MR Global Events & Solutions

Website profil dan layanan untuk **MR Global Events & Solutions**, event organizer
outbound, team building, adventure, dan MICE di Bogor, Puncak, Jabodetabek,
Sukabumi, Bandung, dan seluruh Indonesia.

Stack: Laravel, Blade, Tailwind CSS, Vite, dan Filament untuk panel admin.

## Menjalankan di lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

`.env.example` memakai SQLite. Untuk MySQL, aktifkan blok MySQL di file itu dan
sesuaikan kredensialnya. Salin `.env.production.example` hanya untuk server
produksi.

Buka situs di `http://127.0.0.1:8000` dan panel admin di `/admin`.

## Akun admin

Isi `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env`, lalu jalankan:

```bash
php artisan db:seed --class=AdminUserSeeder
```

Seeder memperbarui akun yang sudah ada, jadi menjalankannya lagi akan merotasi
password. Untuk mengganti password tanpa akses database:

```bash
php artisan admin:password admin@contoh.com
```

Profil dan reset password juga tersedia di panel. Jangan commit `.env`.

## Konten dan fitur

- Teks resmi ada di `docs/CONTENT.md`; jangan mengarang testimoni, harga, nama
  klien, atau angka.
- Section yang datanya belum ada disembunyikan lewat flag di `config/site.php`
  (`testimonials`, `portfolio`, `packages`, `blog`, `map`, `social_media`).
- Halaman publik portofolio, artikel, dan paket hanya aktif jika flag menyala
  **dan** ada konten aktif. Tautan navigasi mengikuti kondisi yang sama.
- Musim berjalan diatur dari **Kalender Musiman** di panel. Hanya satu musim
  aktif yang tampil; prioritas tertinggi menang. Pratinjau admin memakai
  `/?preview={id}` dan diberi `noindex`.
- Foto banner, layanan, portofolio, dan artikel disimpan di
  `public/images/hero` dan `public/images/media` tanpa `storage:link`.

## Retensi inquiry

Form kontak hanya menyimpan inquiry ke database. Notifikasi email belum aktif.
Setelah klien menyetujui durasi penyimpanan, isi `INQUIRY_RETENTION_DAYS` dan
tambahkan cron `php artisan schedule:run` setiap menit. Perintah manual:

```bash
php artisan inquiries:prune --dry-run
php artisan inquiries:prune
```

## Kualitas

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

Test memakai SQLite `:memory:` (lihat `phpunit.xml`), jadi tidak menyentuh
database lokal.

## Deploy

1. Salin `.env.production.example` menjadi `.env`, isi `APP_KEY`, `APP_URL`,
   database, dan `TRUSTED_PROXIES` bila di belakang Cloudflare/proxy.
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate --force`
4. `php artisan filament:assets`
5. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
6. Pastikan `public/build` sudah diunggah dan document root mengarah ke `public`.
7. Pastikan `public/images/hero` dan `public/images/media` writable.

`public/build` dilacak git. Aset Filament tidak dilacak, jadi langkah
`filament:assets` wajib dijalankan di server.

## Dokumentasi

- `docs/AGENTS.md` — aturan kerja, konten pasti, dan larangan mengarang konten.
- `docs/DESIGN.md` — sumber kebenaran visual.
- `docs/CONTENT.md` — teks resmi dari klien.
- `docs/SEASONAL.md` — aturan musim dan kalender.
- `docs/CLIENT-QUESTIONS.md` — hal yang masih menunggu klien.
