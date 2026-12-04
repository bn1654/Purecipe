# syntax=docker/dockerfile:1

# --- Установка PHP-зависимостей (Composer) ---
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader \
    --no-interaction

# --- Сборка фронтенд-ресурсов (Vite) ---
FROM node:22-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json vite.config.js ./
RUN npm ci

COPY resources ./resources

COPY --from=vendor /app/vendor ./vendor

COPY public ./public

RUN npm run build

# --- Финальный runtime-образ (PHP-FPM + Nginx) ---
FROM php:8.4-fpm-alpine AS runtime

RUN apk add --no-cache \
    nginx supervisor curl libpng-dev libzip-dev zip unzip \
    oniguruma-dev \
    && docker-php-ext-install \
    pdo_mysql mbstring exif pcntl bcmath gd zip opcache

RUN addgroup -g 1000 -S app && adduser -S app -u 1000 -G app
WORKDIR /var/www/html

COPY --chown=app:app . .

COPY --from=vendor --chown=app:app /app/vendor ./vendor
COPY --from=assets --chown=app:app /app/public/build ./public/build

RUN php artisan package:discover --ansi \
    || rm -f bootstrap/cache/packages.php bootstrap/cache/services.php

RUN chown -R app:app storage bootstrap/cache

COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

USER app
EXPOSE 80

# кэширование конфигов и представлений Blade на этапе запуска
# CMD ["sh", "-c", "php artisan config:cache && php artisan view:cache && /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]