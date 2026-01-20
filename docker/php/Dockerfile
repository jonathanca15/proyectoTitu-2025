FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    git autoconf libtool libzip-dev zip openssl openssl-dev gmp gmp-dev \
    linux-headers \
    $PHPIZE_DEPS

RUN pecl install grpc protobuf \
    && docker-php-ext-enable grpc protobuf \
    && docker-php-ext-install pdo pdo_mysql bcmath gmp exif zip

# Instalar composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
