FROM php:8.3-fpm-alpine

# Install dependencies
RUN apk add --no-cache \
    curl \
    git \
    zip \
    unzip \
    libpq-dev \
    mysql-client

# Install PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    pdo_pgsql \
    bcmath \
    json

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set working directory
WORKDIR /app

# Copy composer files
COPY backend/composer.json backend/composer.lock* ./

# Install PHP dependencies
RUN composer install --no-dev --no-interaction --prefer-dist

# Copy application code
COPY backend/ .

# Copy environment file
COPY backend/.env.example .env

# Create necessary directories
RUN mkdir -p storage/logs bootstrap/cache && \
    chmod -R 775 storage bootstrap/cache

# Generate application key
RUN php artisan key:generate --force

# Generate JWT secret
RUN php artisan jwt:secret --force

# Expose port
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]
