
FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql

WORKDIR /var/www/html

COPY . /var/www/html/

COPY config/database.example.php /var/www/html/config/database.php

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
