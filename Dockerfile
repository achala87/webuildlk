FROM dunglas/frankenphp:1-php8.4
RUN install-php-extensions gd pdo_sqlite opcache zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
RUN composer dump-autoload --optimize --no-dev && chmod +x docker/start.sh
ENV APP_NAME=BuildLK APP_ENV=production APP_DEBUG=false APP_URL=https://buildlk.org \
    DB_CONNECTION=sqlite DB_DATABASE=/data/buildlk.sqlite SESSION_DRIVER=cookie CACHE_DRIVER=file \
    QUEUE_CONNECTION=sync LOG_CHANNEL=stderr MAIL_MAILER=log
CMD ["docker/start.sh"]
