#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/framework/cache \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public \
         bootstrap/cache
touch database/database.sqlite

php artisan migrate --force

if [ ! -f database/.seeded ]; then
    php artisan db:seed --force
    touch database/.seeded
fi

exec php artisan serve --host=0.0.0.0 --port=8000
