#!/bin/sh
set -e

cd /var/www

# Wait for postgres
echo "Waiting for PostgreSQL..."
until php -r "new PDO('pgsql:host=postgres;port=5432;dbname=time_cafe', 'time_cafe', 'secret');" 2>/dev/null; do
    sleep 1
done
echo "PostgreSQL is ready."

# Run migrations
php artisan migrate --force --no-interaction

# Seed if database is empty
php artisan db:seed --force --no-interaction 2>/dev/null || true

# Clear and cache config
php artisan config:cache
php artisan route:cache

# Create MinIO storage symlink
php artisan storage:link --force 2>/dev/null || true

exec php-fpm
