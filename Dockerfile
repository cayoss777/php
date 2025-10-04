FROM php:8.1-apache

# Instalar mysqli y extensiones necesarias
RUN docker-php-ext-install mysqli
RUN docker-php-ext-enable mysqli
RUN a2enmod rewrite

# Copiar tu código
COPY . /var/www/html/

