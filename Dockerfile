FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY vite.config.js ./
COPY resources resources
RUN npm run build

FROM dunglas/frankenphp:1-php8.4
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN install-php-extensions opcache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer.json composer.lock ./
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && composer install --no-dev --no-scripts --no-autoloader --no-interaction
COPY . .
COPY --from=assets /app/public/build public/build
RUN composer dump-autoload --no-dev --optimize \
    && php artisan view:cache \
    && rm -f storage/app/database.sqlite* \
    && chown -R www-data:www-data storage bootstrap/cache /data/caddy /config/caddy

ENV SERVER_NAME=:8080 LOG_CHANNEL=stderr
USER www-data
EXPOSE 8080
VOLUME /app/storage/app
HEALTHCHECK CMD curl -fsS http://localhost:8080/up || exit 1
CMD ["sh", "-c", "php artisan migrate --force && exec frankenphp run --config /etc/frankenphp/Caddyfile"]
