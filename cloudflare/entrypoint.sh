#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env && [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force || true
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ] && [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
    chown www-data:www-data database/database.sqlite
    php artisan migrate --seed --force || true
fi

if [ ! -L public/storage ]; then
    php artisan storage:link --force || true
fi

chown -R www-data:www-data storage bootstrap/cache database

php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
