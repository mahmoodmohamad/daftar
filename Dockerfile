# syntax=docker/dockerfile:1

# --- 1. Front-end assets (Vite + Tailwind) ---
FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY . .
RUN npm run build

# --- 2. PHP 8.4 + Apache runtime ---
FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libonig-dev libsqlite3-dev libzip-dev \
    && docker-php-ext-install -j"$(nproc)" mbstring pdo_sqlite bcmath zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN printf '%s\n' \
      '<VirtualHost *:80>' \
      '    DocumentRoot /var/www/html/public' \
      '    SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on' \
      '    <Directory /var/www/html/public>' \
      '        Options FollowSymLinks' \
      '        AllowOverride All' \
      '        Require all granted' \
      '    </Directory>' \
      '    ErrorLog ${APACHE_LOG_DIR}/error.log' \
      '    CustomLog ${APACHE_LOG_DIR}/access.log combined' \
      '</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-scripts --no-interaction \
    && mkdir -p database storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database

# Bind Apache to Render's $PORT, prepare SQLite and seed the demo data on a fresh disk.
RUN printf '%s\n' \
      '#!/bin/sh' \
      'set -e' \
      'PORT="${PORT:-10000}"' \
      'sed -i "s/^Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf' \
      'sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf' \
      'cd /var/www/html' \
      'if [ ! -f database/database.sqlite ]; then' \
      '  echo "Fresh filesystem: creating the SQLite database and seeding demo data"' \
      '  touch database/database.sqlite' \
      '  php artisan migrate --force' \
      '  php artisan db:seed --force' \
      'else' \
      '  php artisan migrate --force' \
      'fi' \
      'php artisan config:cache' \
      'php artisan route:cache || true' \
      'php artisan view:cache || true' \
      'chown -R www-data:www-data storage bootstrap/cache database' \
      'exec apache2-foreground' > /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh

EXPOSE 10000
CMD ["/usr/local/bin/start.sh"]
