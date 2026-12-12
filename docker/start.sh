#!/bin/sh
set -e
cd /var/www/html

# Render tells us which port to listen on (default 10000)
PORT="${PORT:-10000}"
sed -ri "s/Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# .env file (real values come from environment variables)
[ -f .env ] || touch .env
if [ -z "$APP_KEY" ]; then
  export APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
fi

# Fresh SQLite database with demo data on first start
if [ ! -f "$DB_DATABASE" ]; then
  touch "$DB_DATABASE"
  php artisan migrate --force --seed
else
  php artisan migrate --force
fi
chown -R www-data:www-data storage bootstrap/cache database

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
