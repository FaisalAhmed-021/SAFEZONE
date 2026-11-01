#!/bin/sh
set -e

# Render tells the app which port to listen on
PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# only used when DB_CONNECTION=sqlite (local tests)
if [ -z "${DB_CONNECTION}" ] || [ "${DB_CONNECTION}" = "sqlite" ]; then
  touch database/database.sqlite
fi

php artisan package:discover --ansi
php artisan config:cache
php artisan view:cache

# create / update tables on every start (safe to repeat)
php artisan migrate --force

# areas people can choose when registering (safe to repeat)
if [ "${RUN_SEEDER:-true}" = "true" ]; then
  php artisan db:seed --force
fi

# optional: create / reset the admin account from environment variables.
# Remove ADMIN_PASSWORD from Render after the first successful deploy.
if [ -n "${ADMIN_USERNAME}" ] && [ -n "${ADMIN_EMAIL}" ] && [ -n "${ADMIN_PASSWORD}" ]; then
  php artisan safezone:make-admin \
    --username="${ADMIN_USERNAME}" \
    --name="${ADMIN_NAME:-$ADMIN_USERNAME}" \
    --email="${ADMIN_EMAIL}" \
    --password="${ADMIN_PASSWORD}"
fi

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
