FROM composer:2 AS composer

FROM php:8.4-cli
WORKDIR /var/www/html

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY composer.json ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload --no-interaction
