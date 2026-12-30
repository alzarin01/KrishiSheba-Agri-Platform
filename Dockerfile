

FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    nginx \
    git \
    unzip \
    curl \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libicu-dev \
    libxml2-dev \
    nodejs \
    npm \
    python3-venv \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        pgsql \
        bcmath \
        zip \
        opcache \
        mbstring \
        intl \
        pcntl \
        xml \
        gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# Our own CNN for the leaf scanner; docker/start.sh runs it beside the site
RUN python3 -m venv ai_service/.venv \
    && ai_service/.venv/bin/pip install --no-cache-dir -r ai_service/requirements.txt

RUN composer install --no-dev --optimize-autoloader --no-interaction

# Live chat goes through nginx on the site's own address. This key is public by design; the secret is made at start.
RUN npm install && VITE_REVERB_APP_KEY=krishisheba-live VITE_REVERB_PORT=443 VITE_REVERB_SCHEME=https npm run build

RUN mkdir -p storage/framework/cache storage/framework/sessions \
    storage/framework/views bootstrap/cache

RUN chown -R www-data:www-data storage bootstrap/cache

COPY docker/nginx.conf /etc/nginx/sites-available/default
COPY docker/start.sh /start.sh
RUN printf "upload_max_filesize=10M\npost_max_size=12M\n" > /usr/local/etc/php/conf.d/uploads.ini

RUN chmod +x /start.sh

# Few PHP workers, so the CNN fits in 512 MB beside them
RUN printf "[www]\npm = ondemand\npm.max_children = 4\npm.process_idle_timeout = 30s\n" > /usr/local/etc/php-fpm.d/zz-small.conf

# Render shows what goes to stderr. The free processor is slow, so the CNN gets more time to answer.
ENV LOG_CHANNEL=stderr PUBLIC_DISK_DRIVER=kept AI_SERVICE_TIMEOUT=60 CNN_SMALL_SERVER=1

EXPOSE 10000

CMD ["/start.sh"]

