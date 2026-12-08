# syntax=docker/dockerfile:1
# Dockerfile RoadResQ Web (multi-stage)
#   stage vendor : install dependency PHP pakai Composer
#   stage assets : build CSS/JS (Tailwind + Vite) pakai Node
#   stage app    : image akhir PHP-FPM yang menjalankan Laravel
#   stage web    : image Nginx yang berisi file public + hasil build asset

# ---------- 1. dependency PHP ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

# ---------- 2. build asset frontend ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

# ---------- 3. aplikasi Laravel (PHP-FPM) ----------
FROM php:8.3-fpm-alpine AS app
WORKDIR /var/www/html

# ekstensi PHP yang dibutuhkan: PostgreSQL, GD (JPEG/WebP), zip (XLSX), intl, opcache
# dipasang pakai install-php-extensions supaya library sistem (libpng, libpq, dll) ikut terpasang otomatis
ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql gd zip intl opcache

COPY docker/php/roadresq.ini /usr/local/etc/php/conf.d/roadresq.ini
COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=vendor /app/vendor ./vendor
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p storage/app/photos storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data
EXPOSE 9000
ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]

# ---------- 4. web server (Nginx) ----------
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY public /var/www/html/public
COPY --from=assets /app/public/build /var/www/html/public/build
EXPOSE 80
