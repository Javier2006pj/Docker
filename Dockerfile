FROM php:8.2-apache
LABEL authors="Javier"

RUN apt update
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Instalación del driver PDO para Mysql, falta añadir más adelante mysqli
RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html

# Copiamos todos los ficheros del proyecto y subcarpetas de nuestro proyecto a la imagen.
# No es bueno hacerlo para subir la imagen a Docker Hub.
# COPY . /var/www/html/

# Copiamos el archivo de configuración de Xdebug personalizado.
COPY ./xdebug.ini /usr/local/etc/php/conf.d/docker-xdebug.ini