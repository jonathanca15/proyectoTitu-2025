FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    git autoconf libtool libzip-dev zip openssl openssl-dev gmp gmp-dev $PHPIZE_DEPS \
    && pecl install grpc \
    && docker-php-ext-enable grpc \
    && docker-php-ext-install pdo pdo_mysql bcmath gmp exif zip

WORKDIR /var/www/html

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
