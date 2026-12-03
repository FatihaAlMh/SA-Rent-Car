# Multi-stage production container for GeoParc SaaS (PHP 8.2 FPM + OPcache JIT)
FROM php:8.2-fpm-alpine AS base

RUN apk add --no-cache \
    libpng-dev libjpeg-turbo-dev freetype-dev \
    libzip-dev curl-dev icu-dev openssl-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_mysql mysqli gd zip opcache pcntl \
    && apk del --no-cache

# Production PHP + OPcache + JIT tuning
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.enable_cli=1'; \
    echo 'opcache.memory_consumption=192'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=10000'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'opcache.jit=tracing'; \
    echo 'opcache.jit_buffer_size=64M'; \
    echo 'expose_php=Off'; \
    echo 'memory_limit=256M'; \
    echo 'max_execution_time=30'; \
} > /usr/local/etc/php/conf.d/geoparc-prod.ini

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p storage/logs storage/cache storage/backups \
    && chown -R www-data:www-data storage image file_client file_vehicule file_ste file_infraction

USER www-data

HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 \
    CMD php -r "exit(@fsockopen('127.0.0.1', 9000) ? 0 : 1);"

EXPOSE 9000
CMD ["php-fpm"]
