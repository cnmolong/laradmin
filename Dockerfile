FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    linux-headers \
    $PHPIZE_DEPS \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    zip \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    sqlite-dev \
    curl-dev \
    openssl-dev \
    brotli-dev \
    c-ares-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        pdo_sqlite \
        mbstring \
        gd \
        zip \
        bcmath \
        pcntl \
        intl \
        opcache \
        sockets \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && pecl install swoole-5.1.6 \
    && docker-php-ext-enable swoole \
    && apk del $PHPIZE_DEPS

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-interaction --optimize-autoloader

RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 8000

CMD ["sh", "-c", "rm -f storage/laravels.pid && php bin/laravels start"]
