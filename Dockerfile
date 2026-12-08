# ─────────────────────────────────────────────────────────────────────────────
# Mosque Portal — Multi-stage Dockerfile
# ─────────────────────────────────────────────────────────────────────────────
#
# Stage 1 — Node: build frontend assets (CSS + JS via Vite)
# Stage 2 — PHP:  production PHP-FPM image with all extensions
#
# Usage:
#   docker build -t mosque-portal .
#   docker-compose up -d
#
# ─────────────────────────────────────────────────────────────────────────────

# ── Stage 1: Frontend build ───────────────────────────────────────────────────
FROM node:20-alpine AS frontend

WORKDIR /app

# Copy package files first (layer-cache friendly)
COPY package.json package-lock.json ./
RUN npm ci --prefer-offline

# Copy source needed for the build
COPY vite.config.js postcss.config.js tailwind.config.js ./
COPY resources/css  ./resources/css
COPY resources/js   ./resources/js

RUN npm run build


# ── Stage 2: PHP application ──────────────────────────────────────────────────
FROM php:8.2-fpm-alpine AS app

# ── System dependencies ───────────────────────────────────────────────────────
RUN apk add --no-cache \
        nginx \
        supervisor \
        bash \
        curl \
        zip \
        unzip \
        libpng-dev \
        libjpeg-turbo-dev \
        libwebp-dev \
        freetype-dev \
        libzip-dev \
        icu-dev \
        oniguruma-dev \
        sqlite-dev \
        mysql-client \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        pdo_sqlite \
        gd \
        zip \
        intl \
        mbstring \
        exif \
        pcntl \
        bcmath \
        opcache

# ── PHP configuration ─────────────────────────────────────────────────────────
COPY docker/php/php.ini /usr/local/etc/php/conf.d/mosque.ini

# ── Nginx configuration ───────────────────────────────────────────────────────
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf

# ── Supervisor configuration ──────────────────────────────────────────────────
COPY docker/supervisord.conf /etc/supervisord.conf

# ── Composer ──────────────────────────────────────────────────────────────────
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ── Application source ────────────────────────────────────────────────────────
WORKDIR /var/www/html

COPY . .

# Copy built frontend assets from Stage 1
COPY --from=frontend /app/public/build ./public/build

# Install PHP dependencies (production only, no dev tools)
RUN composer install \
        --no-dev \
        --optimize-autoloader \
        --no-interaction \
        --prefer-dist

# ── File permissions ──────────────────────────────────────────────────────────
RUN chown -R www-data:www-data \
        storage \
        bootstrap/cache \
    && chmod -R 775 \
        storage \
        bootstrap/cache

# ── Entrypoint ────────────────────────────────────────────────────────────────
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
