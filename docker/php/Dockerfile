FROM php:8.4-fpm-alpine

RUN apk add --no-cache libpng-dev libjpeg-turbo-dev libwebp-dev freetype-dev \
 && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
 && docker-php-ext-install pdo_mysql gd opcache

RUN { \
      echo 'upload_max_filesize=12M'; \
      echo 'post_max_size=14M'; \
      echo 'memory_limit=256M'; \
      echo 'expose_php=Off'; \
      echo 'opcache.validate_timestamps=1'; \
      echo 'opcache.revalidate_freq=0'; \
    } > /usr/local/etc/php/conf.d/northnet.ini

WORKDIR /var/www/html
