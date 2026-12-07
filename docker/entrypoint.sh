#!/bin/sh
set -e
cd /var/www/html

STORAGE="${LARAVEL_STORAGE_PATH:-/var/www/html/storage}"
php docker/prepare-storage.php || true

# Storage symlink (galeri, bukti bayar), dibuat bila belum ada
[ -L public/storage ] || php artisan storage:link || true

# Migrate (idempotent). Gagal tidak menghentikan web.
php artisan migrate --force || echo "migrasi gagal, periksa koneksi database"

# Cache produksi (ditulis ke /tmp, lihat variabel APP_*_CACHE di Dockerfile)
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Sebagian hosting mengirim nomor port lewat PORT; bawaan 80
sed -ri "s/^Listen [0-9]+/Listen ${PORT:-80}/" /etc/apache2/ports.conf 2>/dev/null || true
sed -ri "s/<VirtualHost [*]:[0-9]+>/<VirtualHost *:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf 2>/dev/null || true

chown -R www-data:www-data "$STORAGE" 2>/dev/null || true
# Bila chown tidak diizinkan hosting, tetap pastikan proses web bisa menulis
runuser -u www-data -- test -w "$STORAGE/framework/views" 2>/dev/null || chmod -R a+rwX "$STORAGE" || true

# Satu proses latar bergantian (hemat memori untuk hosting kecil): kirim antrean email
# tiap ~20 detik, jalankan penjadwal (pesanan kedaluwarsa) sekali per menit.
(
    last=""
    while true; do
        now=$(date +%Y%m%d%H%M)
        if [ "$now" != "$last" ]; then
            runuser -u www-data -- php artisan schedule:run || true
            last=$now
        fi
        runuser -u www-data -- php artisan queue:work database --queue=mail --stop-when-empty --tries=5 --timeout=60 || true
        sleep 20
    done
) &

exec "$@"
