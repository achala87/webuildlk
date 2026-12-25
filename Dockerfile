FROM dunglas/frankenphp:1-php8.4
RUN install-php-extensions gd pdo_sqlite opcache zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
RUN composer dump-autoload --optimize --no-dev && chmod +x docker/start.sh
CMD ["docker/start.sh"]
