FROM php:8.5-cli

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libzip-dev \
        unzip \
        zlib1g-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install gd intl pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY composer.json composer.lock ./
COPY bin/patch-mesour.php bin/patch-mesour.php
COPY bin/import-dump.sh bin/import-dump.sh
RUN composer install --no-dev --no-interaction --prefer-dist

COPY . .
RUN php bin/patch-mesour.php
RUN mkdir -p log temp

EXPOSE 8000
CMD ["php", "-S", "0.0.0.0:8000", "-t", "www", "www/index.php"]
