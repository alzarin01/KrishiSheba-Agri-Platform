
#!/bin/bash
set -e

cd /var/www/html

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

# Live chat (Reverb) runs inside this container; START_REVERB=0 turns it off and the chat asks for messages instead
if [ "${START_REVERB:-1}" = "1" ]; then
    export BROADCAST_CONNECTION=reverb REVERB_APP_ID=krishisheba REVERB_APP_KEY=krishisheba-live
    export REVERB_APP_SECRET="$(php -r 'echo bin2hex(random_bytes(20));')"
    export REVERB_HOST=127.0.0.1 REVERB_PORT=8080 REVERB_SCHEME=http REVERB_SERVER_HOST=127.0.0.1 REVERB_SERVER_PORT=8080
fi

php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan migrate --force
php artisan demo:prepare
php artisan uploads:restore
php artisan storage:link --force

# The commands above run as root; the web server needs to write to what they created
chown -R www-data:www-data storage bootstrap/cache

# The CNN behind the leaf scanner. If it ever stops it starts again, and the site runs on without it.
(
    cd ai_service
    while true; do
        nice -n 5 .venv/bin/python -m uvicorn main:app --host 127.0.0.1 --port 8001 --log-level warning || true
        sleep 5
    done
) &

if [ "${START_REVERB:-1}" = "1" ]; then
    (
        while true; do
            php -d memory_limit=96M artisan reverb:start || true
            sleep 5
        done
    ) &
fi

php-fpm -D
nginx -g "daemon off;"
