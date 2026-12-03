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

Profil, reset password, dan 2FA aplikasi juga tersedia di panel. Setelah login,
buka **Profil → Keamanan** untuk memindai QR dengan aplikasi authenticator dan
menyimpan recovery code. Contoh env produksi memakai `ADMIN_MFA_REQUIRED=true`:
admin diminta menyiapkan 2FA saat login pertama, jadi simpan recovery code saat
itu. Untuk lokal biarkan `false`. Jangan commit `.env`.

## Form kontak dan WhatsApp

Form kontak tidak menyimpan apa pun dan tidak mengirim email. Setelah pengunjung
menekan kirim, isi form dirangkai menjadi pesan WhatsApp (`app/Support/ContactMessage.php`)
dan halaman Kontak langsung membuka chat ke nomor klien. Tombol **Buka WhatsApp**
tetap tampil sebagai cadangan bila perpindahan otomatis diblokir peramban.
Redirect langsung ke `wa.me` dari POST tidak dipakai karena CSP `form-action`
memblokirnya. Karena tidak ada data tersimpan, tidak ada inbox, ekspor, atau
retensi data pengunjung di sisi situs.

## Konten dan fitur

- Teks situs berasal dari klien; jangan mengarang testimoni, harga, nama klien,
  atau angka.
- Testimoni, portofolio, paket, dan artikel diisi admin dari panel. Section dan
  menunya muncul otomatis begitu ada isi yang aktif, dan tersembunyi selama
  kosong. Flag di `config/site.php` (`features`) hanya tombol darurat untuk
  mematikan satu fitur; `map` tetap mati sampai alamat basecamp ada.
- Akun sosial media diisi admin di menu **Sosial media**. Baris yang aktif tampil
  di footer dan dikirim sebagai `sameAs` di structured data; tanpa baris, tidak
  ada yang tampil.
- Musim berjalan diatur dari **Kalender Musiman** di panel. Hanya satu musim
  aktif yang tampil; prioritas tertinggi menang. Pratinjau admin memakai
  `/?preview={id}` dan diberi `noindex`.
- Foto dokumentasi diisi admin di menu **Galeri foto** (boleh banyak foto sekali unggah). Foto bisa dikaitkan ke satu layanan (tampil juga di halaman layanan itu) dan ditandai "Tampilkan di beranda" untuk strip beranda. Halaman `/galeri` dan menunya tersembunyi selama belum ada foto aktif. Beberapa banner aktif berfoto bergantian di hero beranda.
- Foto unggahan otomatis dikecilkan (sisi terpanjang 1600 px) dan disimpan sebagai WebP, jadi foto ponsel 5-8 MB menjadi sekitar 150-400 KB. Batas unggah mentah 10 MB. Untuk foto yang sudah terlanjur diunggah, jalankan `php artisan images:optimize --dry-run` untuk melihat perkiraan hemat, lalu `php artisan images:optimize`. Butuh ekstensi `php-gd` dengan WebP.
- Foto banner, layanan, portofolio, dan artikel disimpan di
  `public/images/hero` dan `public/images/media` tanpa `storage:link`.

## Kualitas

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

Test memakai SQLite `:memory:` (lihat `phpunit.xml`), jadi tidak menyentuh
database lokal.

## Deploy (VPS 2 vCPU, 2 GB RAM)

Basis data produksi memakai **SQLite**: tidak ada server database yang memakan
RAM, backup cukup menyalin satu file, dan beban tulis hanya dari admin. Server
cukup Nginx, PHP 8.4 FPM, dan Composer.

1. Salin `.env.production.example` menjadi `.env`, isi `APP_KEY`, `APP_URL`,
   `DB_DATABASE` (path absolut), dan `TRUSTED_PROXIES` bila di belakang proxy.
2. `composer install --no-dev --optimize-autoloader`
3. `touch database/database.sqlite`, lalu pastikan pemilik file dan folder
   `database/` adalah user PHP-FPM (SQLite perlu menulis file sementara di folder itu).
4. `php artisan migrate --force`
5. `php artisan db:seed --class=AdminUserSeeder --force`
6. `php artisan db:seed --class=LaunchContentSeeder --force` (layanan, layanan
   pendukung, dan banner awal; hanya membuat baris yang belum ada, jadi aman
   diulang).
7. `php artisan filament:assets`
8. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
9. Document root Nginx mengarah ke `public`; `public/build` ikut ter-deploy.
10. Naikkan batas unggah: PHP `upload_max_filesize=12M` dan `post_max_size=14M`, Nginx `client_max_body_size 14m;`. Tanpa ini unggahan foto di atas 1-2 MB ditolak server.
11. Pastikan `public/images/hero`, `public/images/media`, `storage`, dan
    `bootstrap/cache` writable oleh user PHP-FPM.
12. Jadwalkan backup (lihat di bawah). Tidak perlu cron Laravel atau queue worker.

`public/build` dilacak git. Aset Filament tidak dilacak, jadi langkah
`filament:assets` wajib dijalankan di server.

## Catatan produksi

- Isi `TRUSTED_PROXIES` bila di belakang Cloudflare atau proxy. Tanpa ini semua
  pengunjung tampak berasal dari satu IP dan batas form kontak berlaku untuk
  seluruh situs.
- Setelah akun admin dibuat, kosongkan `ADMIN_PASSWORD` di `.env`, lalu
  `php artisan config:clear` dan cache ulang. Rotasi berikutnya lewat
  `php artisan admin:password`.
- Situs tidak mengirim email ke pengunjung. Email hanya dipakai untuk tautan lupa
  password admin; selama `MAIL_MAILER=log`, ganti password lewat
  `php artisan admin:password`.
- `APP_URL` harus sama persis dengan host kanonik; canonical, sitemap, robots, dan
  tautan reset password memakainya. Arahkan host lain dengan redirect 301.
- Backup harian dari VPS: salin file SQLite dengan perintah yang aman terhadap
  penulisan (`sqlite3 database/database.sqlite ".backup /path/backup.sqlite"`),
  bersama folder `public/images/hero` dan `public/images/media`. Simpan di luar
  document root dan uji restore berkala.
