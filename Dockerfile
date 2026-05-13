FROM php:8.2-apache

RUN docker-php-ext-install mysqli

RUN apt-get update && apt-get install -y \
    curl \
    libcurl4-openssl-dev

RUN docker-php-ext-install curl

RUN a2enmod rewrite

WORKDIR /var/www/html