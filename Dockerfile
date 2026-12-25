FROM php:8.3-apache

# System dependencies and PHP extensions required by Laravel & X-Laundry
RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    libicu-dev libzip-dev libonig-dev libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd intl zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache on port 8080 with AllowOverride All for Laravel public/.htaccess
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/Listen 80/Listen 8080/g' /etc/apache2/ports.conf \
    && sed -ri -e 's/:80>/:8080>/g' /etc/apache2/sites-available/*.conf \
    && printf "ServerName localhost\n<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n" > /etc/apache2/conf-available/xlaundry.conf \
    && a2enconf xlaundry \
    && apache2ctl -t

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . /var/www/html

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && cp .env.example .env \
    && php artisan key:generate --force \
    && touch database/database.sqlite \
    && php artisan migrate --seed --force \
    && php artisan storage:link --force \
    && mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database .env \
    && sed -i 's/\r$//' cloudflare/entrypoint.sh \
    && chmod +x cloudflare/entrypoint.sh

EXPOSE 8080
ENTRYPOINT ["/var/www/html/cloudflare/entrypoint.sh"]
