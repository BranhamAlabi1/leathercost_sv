
FROM php:8.4-cli-bookworm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libpq-dev \
    libonig-dev \
    libzip-dev \
    libxml2-dev \
    && docker-php-ext-install \
    pdo_pgsql \
    mbstring \
    bcmath \
    pcntl \
    zip \
    xml \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY docker/php-app.ini /usr/local/etc/php/conf.d/99-leathercost.ini
