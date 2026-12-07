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

# Render mengirim nomor port lewat PORT
sed -ri "s/^Listen [0-9]+/Listen ${PORT:-80}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost [*]:[0-9]+>/<VirtualHost *:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf

chown -R www-data:www-data storage bootstrap/cache

# Proses latar: penjadwal (pesanan kedaluwarsa) dan antrean email, dinyalakan ulang bila berhenti
(while true; do runuser -u www-data -- php artisan schedule:work || true; sleep 10; done) &
(while true; do runuser -u www-data -- php artisan queue:work database --queue=mail --sleep=5 --tries=5 --timeout=60 --max-time=3600 || true; sleep 5; done) &

exec "$@"
