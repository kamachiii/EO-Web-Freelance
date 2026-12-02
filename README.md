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

Form kontak menyimpan inquiry, lalu menampilkan konfirmasi dengan tombol
**Buka WhatsApp** yang sudah berisi ringkasan pesan. Redirect langsung ke
`wa.me` tidak dipakai karena CSP `form-action` memblokir perpindahan dari submit
form ke domain lain. Tombol WhatsApp langsung tetap tersedia di header, halaman
kontak, dan tombol mengambang di mobile.

## Notifikasi inquiry

Form kontak selalu menyimpan inquiry ke database. Notifikasi email bersifat
opsional dan hanya aktif jika `INQUIRY_NOTIFICATION_EMAIL` diisi. Isi juga
konfigurasi `MAIL_*` yang benar; `MAIL_MAILER=log` hanya menulis email ke log,
bukan mengirimnya.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.domain-anda.example
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
INQUIRY_NOTIFICATION_EMAIL=admin@domain-anda.example
```

Jika pengiriman gagal, inquiry tetap tersimpan dan error dicatat ke log tanpa
membatalkan form. Di panel admin, inquiry bisa dilihat, diubah statusnya, atau
diekspor ke CSV. File CSV berisi data pribadi; simpan dan bagikan seperlunya.

## Konten dan fitur

- Teks situs berasal dari klien; jangan mengarang testimoni, harga, nama klien,
  atau angka.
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

Inquiry disimpan di database dan bisa diekspor dari panel. Setelah klien
menyetujui durasi penyimpanan, isi `INQUIRY_RETENTION_DAYS` dan tambahkan cron
`php artisan schedule:run` setiap menit. Perintah manual:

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

Server wajib memakai PHP 8.4 (cPanel MultiPHP Manager); dengan PHP 8.3
`composer install` gagal.

1. Salin `.env.production.example` menjadi `.env`, isi `APP_KEY`, `APP_URL`,
   database, SMTP, dan `TRUSTED_PROXIES` bila di belakang Cloudflare/proxy.
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate --force`
4. `php artisan db:seed --class=AdminUserSeeder --force`
5. `php artisan db:seed --class=LaunchContentSeeder --force` (layanan, layanan
   pendukung, dan banner awal; hanya membuat baris yang belum ada, jadi aman
   diulang). `db:seed` tanpa `--class` di produksi juga hanya menjalankan seeder ini
   (data contoh hanya dibuat di lokal dan tes), tetapi tetap pakai perintah
   eksplisit.
6. `php artisan filament:assets`
7. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
8. Pastikan `public/build` sudah diunggah dan document root mengarah ke `public`.
9. Pastikan `public/images/hero` dan `public/images/media` writable.
10. Tambahkan cron `php artisan schedule:run` dan jadwalkan backup database serta
    folder unggahan (lihat catatan produksi di bawah).

`public/build` dilacak git. Aset Filament tidak dilacak, jadi langkah
`filament:assets` wajib dijalankan di server.

## Catatan produksi

- PHP 8.4 wajib. Di cPanel pakai path PHP absolut untuk cron dan perintah
  `artisan` (mis. `/opt/cpanel/ea-php84/root/usr/bin/php`), karena `php` biasa
  sering menunjuk ke versi lama.
- Isi `TRUSTED_PROXIES` bila di belakang Cloudflare atau proxy. Tanpa ini semua
  pengunjung tampak berasal dari satu IP dan batas form kontak berlaku untuk
  seluruh situs.
- Setelah akun admin dibuat, kosongkan `ADMIN_PASSWORD` di `.env`, lalu
  `php artisan config:clear` dan cache ulang. Rotasi berikutnya lewat
  `php artisan admin:password`.
- `MAIL_FROM_ADDRESS` memakai alamat di domain situs. Pengirim `gmail.com` lewat
  SMTP hosting gagal SPF/DKIM/DMARC dan masuk spam.
- `APP_URL` harus sama persis dengan host kanonik; canonical, sitemap, robots, dan
  tautan reset password memakainya. Arahkan host lain dengan redirect 301.
- Backup: setiap entri cron harus satu baris (crontab tidak mendukung penyambung
  baris). Simpan kredensial MySQL di `~/.my.cnf` dengan `chmod 600`, jangan di
  argumen `-p`. Simpan backup di luar `public_html` dan uji restore berkala.
