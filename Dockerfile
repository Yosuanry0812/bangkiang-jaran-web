# ---- Stage 1: build frontend assets ----
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY public/js ./public/js
COPY vite.config.mjs postcss.config.js tailwind.config.js ./
RUN npm run build

# ---- Stage 2: PHP runtime ----
FROM php:8.3-apache
WORKDIR /var/www/html

# php:8.3-apache (trixie) purges build deps; reinstall the -dev packages needed
# by docker-php-ext-install (gd, mbstring/oniguruma, zip, intl)
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libwebp-dev libxml2-dev libicu-dev libonig-dev zlib1g-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring zip gd exif intl opcache \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Batas unggah mengikuti validasi aplikasi (galeri 50 MB/foto, bukti bayar 5 MB)
RUN { echo 'upload_max_filesize=50M'; echo 'post_max_size=210M'; echo 'memory_limit=256M'; echo 'expose_php=Off'; } \
    > /usr/local/etc/php/conf.d/app.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .
COPY --from=assets /app/public/build public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && (php artisan media:warm $(cd storage/app/public && ls galeri/*) || echo "varian foto dibuat saat diakses") \
    && chown -R www-data:www-data storage bootstrap/cache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Batasi proses Apache dan cache PHP agar muat di instance 256 MB
RUN { echo 'StartServers 1'; echo 'MinSpareServers 1'; echo 'MaxSpareServers 2'; echo 'MaxRequestWorkers 4'; \
      echo 'MaxConnectionsPerChild 300'; echo 'KeepAlive Off'; } > /etc/apache2/conf-enabled/zz-hemat-memori.conf \
    && { echo 'opcache.memory_consumption=64'; echo 'opcache.interned_strings_buffer=8'; } \
    > /usr/local/etc/php/conf.d/opcache-hemat.ini

# Semua berkas yang ditulis aplikasi diarahkan ke /tmp (folder aplikasi bisa read-only,
# mis. di Vercel). Diatur setelah build agar varian foto tetap tersimpan di image.
ENV LARAVEL_STORAGE_PATH=/tmp/storage
ENV APP_PACKAGES_CACHE=/tmp/storage/bootstrap/packages.php
ENV APP_SERVICES_CACHE=/tmp/storage/bootstrap/services.php
ENV APP_CONFIG_CACHE=/tmp/storage/bootstrap/config.php
ENV APP_ROUTES_CACHE=/tmp/storage/bootstrap/routes.php
ENV APP_EVENTS_CACHE=/tmp/storage/bootstrap/events.php
RUN chmod -R a+rX /var/www/html
RUN rm -rf public/storage && ln -s /tmp/storage/app/public public/storage \
    && echo 'auto_prepend_file=/var/www/html/docker/prepare-storage.php' > /usr/local/etc/php/conf.d/storage.ini

COPY docker/entrypoint.sh /entrypoint.sh
RUN sed -i 's/\r$//' /entrypoint.sh && chmod +x /entrypoint.sh
EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
