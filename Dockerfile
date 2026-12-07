FROM php:8.3-fpm-alpine

# Install system dependencies and PHP extensions needed for Laravel & network diagnostics
RUN apk add --no-cache \
    bash \
    curl \
    git \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    openssl-dev \
    sqlite-dev \
    unzip \
    && docker-php-ext-install -j$(nproc) \
        ctype \
        intl \
        mbstring \
        pdo_sqlite \
        zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer manifest first for better layer caching
COPY composer.json ./

# Copy application source
COPY . .

# Ensure Laravel writable directories exist
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chmod +x /var/www/html/docker/php/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["/var/www/html/docker/php/entrypoint.sh"]
CMD ["php-fpm"]
