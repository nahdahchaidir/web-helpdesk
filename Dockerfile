# Image produksi untuk Helpdesk (dipakai Railway).
# Tahap 1: dependensi PHP, tahap 2: build aset Vite, tahap 3: aplikasi dengan FrankenPHP.

FROM dunglas/frankenphp:1-php8.4 AS base
RUN install-php-extensions intl zip pcntl opcache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app

FROM base AS vendor
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

FROM node:22-slim AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY . .
# Tailwind juga membaca view paginasi bawaan Laravel dari folder vendor.
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

FROM base
ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && chmod +x docker/start.sh
EXPOSE 8080
CMD ["/app/docker/start.sh"]
