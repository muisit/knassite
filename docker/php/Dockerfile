# Zelfde PHP-versie als op de server, met Apache zodat de .htaccess-bestanden meedoen.
FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libfreetype-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
 && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
 && docker-php-ext-install -j"$(nproc)" gd pdo_mysql \
 && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite expires \
 && mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

COPY vhost.conf /etc/apache2/sites-available/000-default.conf
