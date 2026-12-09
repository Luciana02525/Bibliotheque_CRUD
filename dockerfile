FROM php:8.5-apache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apt-get update && apt-get install -y unzip git \
    && docker-php-ext-install mysqli pdo_mysql