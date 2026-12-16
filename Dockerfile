# PHP + Apache with the mysqli extension the site uses
FROM php:8.3-apache
RUN docker-php-ext-install mysqli \
 && apt-get update && apt-get install -y --no-install-recommends git \
 && rm -rf /var/lib/apt/lists/*
