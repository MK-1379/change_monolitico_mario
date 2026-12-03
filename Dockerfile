FROM node:26-alpine AS assets

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build


FROM php:8.3-apache

RUN apt-get update && apt-get install -y unzip git
RUN docker-php-ext-install pdo_mysql

RUN printf "upload_max_filesize=5M\npost_max_size=30M\n" > /usr/local/etc/php/conf.d/uploads.ini

RUN a2enmod rewrite

RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN chown -R www-data:www-data storage bootstrap/cache

# Enlace public/storage -> storage/app/public para servir las fotos subidas
RUN php artisan storage:link

EXPOSE 80
