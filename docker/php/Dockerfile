FROM php:8.4-fpm-bookworm AS base
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip \
    && docker-php-ext-install pdo_mysql pcntl opcache \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-app.ini

WORKDIR /var/www/html

FROM base AS fpm
COPY docker/php/fpm/zz-app.conf /usr/local/etc/php-fpm.d/zz-app.conf

FROM base AS octane
RUN apt-get update && apt-get install -y --no-install-recommends libbrotli-dev libssl-dev \
    && pecl install swoole-6.3.1 \
    && docker-php-ext-enable swoole \
    && rm -rf /var/lib/apt/lists/* /tmp/pear
CMD ["php", "artisan", "octane:start", "--server=swoole", "--host=0.0.0.0", "--port=8000", \
     "--workers=2", "--task-workers=0", "--max-requests=500"]
