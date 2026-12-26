# Shared PHP-FPM image for Laravel projects on the dev network.
# Based on ~/docker/docker/laravel/php/Dockerfile.
FROM php:8.4-fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        $PHPIZE_DEPS \
        libicu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql pdo_pgsql bcmath gd intl zip opcache exif pcntl \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get purge -y --auto-remove $PHPIZE_DEPS \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

# php-fpm listens on a unix socket in /run/php, a volume shared with the web
# container (nginx: fastcgi_pass unix:/run/php/app.sock). Directory and socket
# are world-writable: php-fpm runs as the host user and nginx's workers connect
# as a different uid.
RUN mkdir -p /run/php \
    && chmod 0777 /run/php \
    && printf '\nlisten = /run/php/app.sock\nlisten.mode = 0666\n' >> /usr/local/etc/php-fpm.d/zz-docker.conf

WORKDIR /var/www/html
