FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev libzip-dev unzip git \
    && docker-php-ext-install pdo_sqlite zip opcache \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite && \
    sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --optimize && \
    mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache && \
    chown -R www-data:www-data database storage bootstrap/cache

EXPOSE 80

CMD ["sh", "-c", "cp -n .env.example .env || true && touch database/database.sqlite && chown www-data:www-data database/database.sqlite && php artisan key:generate --force && php artisan migrate --force && php artisan db:seed --class=ClientSeeder --force && apache2-foreground"]