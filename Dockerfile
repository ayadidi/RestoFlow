
FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    unzip \
    zip \
    libzip-dev \
    && docker-php-ext-install pdo_mysql bcmath zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV APACHE_DOCUMENT_ROOT=/app/public

RUN sed -ri 's!/var/www/html!/app/public!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf

RUN printf "<Directory /app/public>\nAllowOverride All\nRequire all granted\n</Directory>\n" \
    > /etc/apache2/conf-available/restoflow.conf \
    && a2enconf restoflow

WORKDIR /app
