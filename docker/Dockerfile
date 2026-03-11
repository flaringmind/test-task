FROM php:8.4-fpm

ARG user
ARG uid

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libssl-dev \
    openssl \
    ca-certificates \
    pkg-config \
    libzip-dev \
    nano \
    && update-ca-certificates

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip sockets

RUN pecl install redis && docker-php-ext-enable redis \
 && pecl install xdebug && docker-php-ext-enable xdebug

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN useradd -u $uid -ms /bin/bash -g www-data $user

COPY --chown=$user:www-data ../. /var/www

USER $user

EXPOSE 9000

CMD ["php-fpm"]
