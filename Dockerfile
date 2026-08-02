# syntax=docker/dockerfile:1

# Build stage
FROM php:8.2-fpm-alpine AS builder

WORKDIR /app

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    build-base \
    linux-headers \
    libpng-dev \
    libjpeg-turbo-dev \
    libzip-dev \
    freetype-dev \
    postgresql-dev \
    sqlite-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    gd \
    zip \
    pdo \
    pdo_mysql \
    pdo_pgsql \
    pdo_sqlite \
    bcmath \
    ctype \
    fileinfo \
    json

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy composer files
COPY composer.json composer.lock ./

# Install PHP dependencies
RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader

# Copy application code
COPY . .

# Generate Laravel key
RUN php artisan key:generate --force || true

# Install Node.js dependencies (for Vite/Tailwind)
RUN apk add --no-cache nodejs npm && \
    npm ci && \
    npm run build && \
    apk del nodejs npm

# Runtime stage
FROM php:8.2-fpm-alpine

WORKDIR /app

# Install runtime dependencies only
RUN apk add --no-cache \
    libpng \
    libjpeg-turbo \
    freetype \
    postgresql-libs \
    sqlite-libs \
    && docker-php-ext-install -j$(nproc) \
    gd \
    zip \
    pdo \
    pdo_mysql \
    pdo_pgsql \
    pdo_sqlite \
    bcmath \
    ctype \
    fileinfo \
    json

# Copy built application from builder stage
COPY --from=builder /app /app

# Create storage and cache directories with proper permissions
RUN mkdir -p storage/logs bootstrap/cache && \
    chmod -R 777 storage bootstrap/cache

# Set proper file permissions
RUN chown -R www-data:www-data /app

# Expose port for PHP-FPM (not directly, used with Nginx)
EXPOSE 9000

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=40s --retries=3 \
    CMD php -v || exit 1

CMD ["php-fpm"]
