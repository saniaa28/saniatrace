FROM php:8.3-cli-alpine

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    zip \
    unzip \
    icu-dev \
    linux-headers \
    mysql-client

# Install PHP extensions required by Laravel
RUN docker-php-ext-install pdo_mysql mbstring bcmath intl opcache

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy application code
COPY . .

# Install production composer dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Set correct storage permissions
RUN chmod -R 777 storage bootstrap/cache

# Expose Railway port
EXPOSE 8080

# Run migrations, seed demo data, and start Laravel HTTP server on Render/Railway $PORT
CMD ["sh", "-c", "mkdir -p database && touch database/database.sqlite && chmod 777 database database/database.sqlite && chmod -R 777 storage bootstrap/cache && php artisan config:clear && php artisan migrate --force && php artisan db:seed --force && exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"]
