# Local development image: PHP with the extensions the project needs, plus Composer.
# Production servers can use any PHP 8.3+ setup with the same extensions.
FROM php:8.4-cli-alpine

RUN apk add --no-cache icu-libs libzip libpng libjpeg-turbo libwebp freetype \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev libzip-dev libpng-dev libjpeg-turbo-dev libwebp-dev freetype-dev linux-headers \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" gd intl zip exif pcntl pdo_mysql \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Bigger uploads than PHP's 2 MB default, to match the screenshot limit in config/site.php.
RUN printf "upload_max_filesize=12M\npost_max_size=64M\nmemory_limit=512M\n" > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html
