#!/usr/bin/env bash
set -uo pipefail

cd /var/www/html

chown -R www-data:www-data storage bootstrap/cache database 2>/dev/null || true

if [ ! -L public/storage ]; then
    php artisan storage:link --force || true
fi

php artisan config:clear || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec docker-php-entrypoint apache2-foreground
