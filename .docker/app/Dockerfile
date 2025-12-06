FROM php:8.2-apache

RUN a2enmod rewrite
RUN docker-php-ext-install pdo_mysql

ARG APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY public/ public/
