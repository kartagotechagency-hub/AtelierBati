FROM php:8.3-fpm

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        ca-certificates \
        git \
        unzip \
        libpq-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libwebp-dev \
        libonig-dev \
        pkg-config \
    ; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" pdo pdo_pgsql pgsql gd mbstring fileinfo opcache zip; \
    rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json ./
RUN composer install --no-interaction --prefer-dist --no-progress --no-dev || true

COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini

COPY . .

RUN mkdir -p storage/uploads/private storage/uploads/public storage/logs public/uploads \
    && chown -R www-data:www-data storage public/uploads

USER www-data

EXPOSE 9000
CMD ["php-fpm"]
