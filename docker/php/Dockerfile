FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libxml2-dev \
    libonig-dev \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    librabbitmq-dev \
    && docker-php-ext-install -j$(nproc) xml intl mbstring zip pdo pdo_mysql sockets \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd \
    && pecl install amqp \
    && pecl install pcov \
    && docker-php-ext-enable pcov \
    && docker-php-ext-enable amqp \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ARG UID=1000
ARG GID=1000
ARG USERNAME=fmatas

RUN groupadd -g ${GID} ${USERNAME} \
    && useradd -m -u ${UID} -g ${GID} ${USERNAME}

RUN chown -R ${UID}:${GID} /var/www

WORKDIR /var/www

RUN git config --global --add safe.directory /var/www

COPY . .

RUN composer install --no-interaction --prefer-dist --ignore-platform-req=dev

RUN php bin/console cache:clear

RUN chown -R www-data:www-data /var/www

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint
RUN chmod +x /usr/local/bin/docker-entrypoint

ENTRYPOINT ["docker-entrypoint"]
CMD ["php-fpm"]