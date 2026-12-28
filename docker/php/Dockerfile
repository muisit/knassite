# Zelfde PHP-versie als op de server, met Apache zodat de .htaccess-bestanden meedoen.
FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libfreetype-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
 && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
 && docker-php-ext-install -j"$(nproc)" exif gd pdo_mysql \
 && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite expires \
 && mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# Mail gaat niet de deur uit, maar naar de Mailpit-service.
COPY --from=axllent/mailpit /mailpit /usr/local/bin/mailpit
RUN echo 'sendmail_path = "/usr/local/bin/mailpit sendmail --smtp-addr=mailpit:1025 -t -i"' > "$PHP_INI_DIR/conf.d/mail.ini"

RUN printf 'upload_max_filesize=20M\npost_max_size=22M\n' > "$PHP_INI_DIR/conf.d/uploads.ini"

COPY vhost.conf /etc/apache2/sites-available/000-default.conf
