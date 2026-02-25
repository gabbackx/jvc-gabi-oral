FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    sqlite \
    sqlite-dev \
    && docker-php-ext-install pdo pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock* ./
RUN composer install --no-interaction --optimize-autoloader

COPY . .

RUN mkdir -p var && chmod -R 777 var

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
