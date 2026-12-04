#!/bin/sh
set -e

# Render memberikan port lewat variabel PORT
PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Siapkan folder storage (filesystem container kosong setiap deploy)
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache

php artisan config:clear
php artisan storage:link || true

# Jalankan migrasi otomatis jika RUN_MIGRATIONS=true
if [ "${RUN_MIGRATIONS}" = "true" ]; then
    php artisan migrate --force
fi

exec apache2-foreground