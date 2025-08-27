FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    git \
    shadow \
    unzip \
    libzip \
    libpng \
    libwebp \
    libjpeg-turbo \
    freetype

RUN apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    libzip-dev \
    zlib-dev \
    libpng-dev \
    libwebp-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        zip \
        gd \
        opcache \
    && apk del .build-deps \
    && rm -rf /tmp/*

COPY --from=composer:2.7.1 /usr/bin/composer /usr/bin/composer

RUN usermod -u 1000 www-data \
    && mkdir -p /var/www/html \
    && chown -R www-data:www-data /var/www \
    && chmod 1777 /tmp

USER www-data
WORKDIR /var/www/html