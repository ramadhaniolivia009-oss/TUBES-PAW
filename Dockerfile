FROM dunglas/frankenphp:1-php8.4

WORKDIR /app

RUN install-php-extensions pdo_mysql mbstring zip intl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

CMD ["sh", "-c", "php artisan migrate --force && exec frankenphp php-server --listen 0.0.0.0:${PORT:-8080} --root /app/public"]