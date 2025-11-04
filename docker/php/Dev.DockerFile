FROM php:8.4-fpm-alpine

WORKDIR /var/www

# Install libs
RUN apk --update add wget \
      curl \
      build-base \
      autoconf \
      libpq-dev \
      libjpeg-turbo-dev libpng-dev libwebp-dev \
      libzip-dev \
      libxml2-dev \
      libmemcached-dev \
      cyrus-sasl-dev libgsasl-dev \
      oniguruma-dev \
      pcre-dev \
      zlib-dev \
      openssl openssl-dev \
      zip unzip \
      git && \
      docker-php-ext-configure gd --with-jpeg --with-webp && \
      docker-php-ext-install gd bcmath exif zip && \
      docker-php-ext-enable exif && \
      rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Install postgress
RUN apk add postgresql postgresql-dev && docker-php-ext-install pdo_pgsql pcntl

# Copy files
COPY app            /var/www/app
COPY bootstrap      /var/www/bootstrap
COPY config         /var/www/config
COPY database       /var/www/database
COPY public         /var/www/public
COPY resources      /var/www/resources
COPY routes         /var/www/routes
COPY storage        /var/www/storage
COPY artisan        /var/www/artisan

COPY composer.*  ./

# Install composer
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN curl -sS https://getcomposer.org/installer | php -- --filename=composer --install-dir=/usr/local/bin

# Install xdebug
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS && \
    apk add --update linux-headers && \
    pecl install xdebug-3.4.2 && \
    docker-php-ext-enable xdebug && \
    apk del -f .build-deps

# Install vendor's composer
RUN composer install --no-interaction --no-plugins --no-scripts --no-autoloader --prefer-dist

# Add alias
RUN echo "alias a='php artisan'" >> ~/.bashrc

# Update laravel folder permisions
RUN chown -R www-data:www-data /var/www && \
    chmod 755 -R /var/www && \
    chmod 775 -R /var/www/storage && \
    chmod 775 -R /var/www/bootstrap/cache && \
    chmod 777 -R /var/www/storage/logs && \
    chmod 777 -R /var/www/storage/framework
