
#!/bin/bash
set -e

cd /var/www/html

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan migrate --force
php artisan demo:prepare
php artisan storage:link --force

# The commands above run as root; the web server needs to write to what they created
chown -R www-data:www-data storage bootstrap/cache

php-fpm -D
nginx -g "daemon off;"
