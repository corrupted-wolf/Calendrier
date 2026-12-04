FROM php:8.2-apache

# Installe les extensions PHP requises, puis supprime les index apt de l'image finale.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libsqlite3-dev libxml2-dev unzip \
    && docker-php-ext-install dom mbstring pdo_mysql pdo_sqlite xml \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html
COPY . .

RUN composer install --no-interaction --no-progress --prefer-dist \
    && touch .env \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
CMD ["apache2-foreground"]
