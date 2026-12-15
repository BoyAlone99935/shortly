#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on the host's dynamic $PORT (Render/Koyeb)
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Link storage & optimize Laravel caches
php artisan storage:link --force || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations safely on boot
php artisan migrate --force

exec apache2-foreground
