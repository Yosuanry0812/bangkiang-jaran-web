# E-Tourism Bangkiang Jaran Waterfall

Website promosi wisata dan pemesanan tiket online Air Terjun Bangkiang Jaran, Gianyar, Bali. Tersedia dalam Bahasa Indonesia dan Inggris.

## Fitur

**Wisatawan:** informasi wisata dan galeri, daftar/masuk, pemesanan tiket, unggah bukti pembayaran, e-tiket PDF dengan QR, riwayat pesanan.

**Pengelola:** dashboard, kelola tiket dan galeri, verifikasi pembayaran, pemesanan di loket, scan tiket (check-in/check-out), laporan pendapatan (Excel), pengaturan destinasi.

## Teknologi

Laravel 13 (PHP 8.3+), Blade, Alpine.js, Tailwind CSS, Vite, MySQL/MariaDB.

## Instalasi lokal

Prasyarat: PHP 8.3+ (ekstensi `gd`, `zip`, `mbstring`, `pdo_mysql`), Composer, Node.js 24, MySQL (mis. XAMPP).

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

Buat database, isi `DB_*` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000.

### Akun pengelola

Seeder membuat `pengelola@bangkiangjaran.com`. Isi `SEED_ADMIN_PASSWORD` di environment sebelum seeding. Di luar environment `local`, tanpa variabel itu passwordnya acak (atur lewat "Lupa password").

## Konfigurasi penting (`.env`)

| Variabel | Fungsi |
| --- | --- |
| `APP_ENV`, `APP_DEBUG`, `APP_URL` | Di server: `production`, `false`, alamat HTTPS |
| `DB_*` | Koneksi database |
| `MAIL_*` | SMTP untuk e-tiket dan reset password |
| `PAYMENT_ACCOUNT_NAME`, `PAYMENT_*_NUMBER` | Rekening/e-wallet yang ditampilkan saat membayar |
| `PAYMENT_DEMO_MODE` | `true` hanya untuk demo tanpa transfer |
| `PERSIST_UPLOADS` | `true` bila disk hosting tidak permanen |
| `SESSION_DRIVER`, `CACHE_DRIVER` | Di server disarankan `database` |
| `CONTACT_WHATSAPP` | Nomor bantuan |

Jangan pernah menyimpan `.env` atau password di repository.

## Pengujian

```bash
php artisan test
```

## Deployment

`Dockerfile` di akar proyek dipakai untuk hosting berbasis container (termasuk Vercel lewat `vercel.json`). Migrasi dijalankan otomatis saat container mulai.

## Operasional

- Penjadwal (pembatalan pesanan kedaluwarsa): `php artisan schedule:run` setiap menit.
- Antrean email: `php artisan queue:work database --queue=mail`.
- Cadangan database: `php artisan tourism:backup` (Windows: `scripts/backup-db.bat`).

## Keamanan

- Audit paket berjalan otomatis setiap minggu (GitHub Actions) dan Dependabot memantau pembaruan.
- Pasang pemeriksaan rahasia sebelum `git push`: `sh scripts/hooks/pasang.sh`.

## Struktur folder

| Folder | Isi |
| --- | --- |
| `app/` | Controller, model, layanan, middleware |
| `config/` | Konfigurasi aplikasi |
| `database/` | Migrasi dan seeder |
| `resources/` | Tampilan Blade, CSS, JavaScript |
| `lang/` | Terjemahan ID/EN |
| `public/` | Aset publik |
| `routes/` | Daftar rute |
| `tests/` | Tes otomatis |
| `docker/`, `scripts/` | Deployment dan operasional |
