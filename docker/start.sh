#!/bin/sh
set -e

cd /app

if [ ! -f .env ]; then
    cp .env.example .env
fi

# Remove any stale cached bootstrap files before Laravel boots.
rm -f bootstrap/cache/*.php

if [ -z "${APP_KEY:-}" ] && ! grep -Eq '^APP_KEY=.+$' .env; then
    php artisan key:generate --force
fi

php artisan package:discover --ansi || true
php artisan config:clear || true
php artisan cache:clear || true
php artisan route:clear || true
php artisan view:clear || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force || true
fi

php artisan config:cache || true

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
