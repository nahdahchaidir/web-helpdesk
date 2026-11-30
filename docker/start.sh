#!/bin/sh
# Dijalankan setiap container start: siapkan database SQLite di volume, migrasi, lalu jalankan server.
set -e

DB="${DB_DATABASE:-/data/database.sqlite}"
mkdir -p "$(dirname "$DB")" storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

FRESH=0
if [ ! -f "$DB" ]; then
    touch "$DB"
    FRESH=1
fi

php artisan migrate --force

# Data demo hanya diisi saat database pertama kali dibuat, agar tiket yang sudah masuk tidak tertimpa.
if [ "$FRESH" = "1" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec frankenphp php-server --root public/ --listen ":${PORT:-8080}"
