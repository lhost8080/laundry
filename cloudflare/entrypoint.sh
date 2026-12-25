#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

if [ ! -L public/storage ]; then
    php artisan storage:link --force || true
fi

if [ -n "${APP_KEY:-}" ]; then
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

exec apache2-foreground
