# Stage 1: Build Tailwind CSS assets
FROM node:20-alpine AS assets

WORKDIR /app
COPY package.json package-lock.json tailwind.config.js ./
COPY resources/ ./resources/
COPY app/ ./app/
RUN npm ci && npm run build

# Stage 2: Production PHP-FPM + Nginx + Supervisor image
FROM php:8.3-fpm-alpine

# Install Nginx, Supervisor, system libraries, and PHP extension dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    openssl \
    ca-certificates \
    curl-dev \
    icu-dev \
    libxml2-dev \
    libzip-dev \
    oniguruma-dev \
    sqlite-dev \
    && docker-php-ext-install -j$(nproc) \
    mbstring \
    xml \
    curl \
    zip \
    ctype \
    intl \
    pdo_sqlite \
    opcache \
    && mkdir -p /run/nginx

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install production PHP dependencies first for layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

# Copy application source and compiled frontend assets
COPY . .
COPY --from=assets /app/public/css/app.css ./public/css/app.css

# Ensure bootstrap/cache and storage directories exist and are writable
RUN mkdir -p /var/www/html/bootstrap/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/logs \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Generate optimized autoloader
RUN composer dump-autoload --optimize --no-dev

# Configure Nginx, Supervisor, OPcache, and Entrypoint
COPY docker/nginx.conf /etc/nginx/http.d/default.conf.template
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Ensure Laravel writable directories exist with proper permissions
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
