#!/bin/sh
# Entrypoint container app: siapkan APP_KEY, tunggu database, migrasi, seed, lalu jalankan php-fpm.
set -e
cd /var/www/html

# APP_KEY dibuat sekali lalu disimpan di volume, supaya tidak berubah saat container dibuat ulang
if [ -z "$APP_KEY" ]; then
    KEY_FILE=storage/app/.app_key
    if [ ! -f "$KEY_FILE" ]; then
        echo "base64:$(head -c 32 /dev/urandom | base64)" > "$KEY_FILE"
        echo "[entrypoint] APP_KEY baru dibuat"
    fi
    export APP_KEY="$(cat "$KEY_FILE")"
fi

echo "[entrypoint] menunggu PostgreSQL di $DB_HOST:$DB_PORT ..."
until php -r 'try { new PDO("pgsql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); } catch (Throwable $e) { exit(1); }' >/dev/null 2>&1; do
    sleep 2
done

mkdir -p storage/app/photos storage/framework/cache storage/framework/sessions storage/framework/views storage/logs

php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[entrypoint] RoadResQ siap"
exec "$@"
