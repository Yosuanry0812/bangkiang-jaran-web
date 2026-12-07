#!/bin/sh
set -e
cd /var/www/html

# Storage symlink (galeri, bukti bayar) — idempotent
[ -L public/storage ] || php artisan storage:link

# Migrate — idempotent, aman dijalankan tiap boot
php artisan migrate --force

# Cache produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Sebagian hosting mengirim nomor port lewat PORT; bawaan 80
sed -ri "s/^Listen [0-9]+/Listen ${PORT:-80}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost [*]:[0-9]+>/<VirtualHost *:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf

chown -R www-data:www-data storage bootstrap/cache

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
