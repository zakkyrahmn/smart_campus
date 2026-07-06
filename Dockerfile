# ─────────────────────────────────────────────────────────────
# Stage 1: Node.js – build frontend assets
# ─────────────────────────────────────────────────────────────
FROM node:20-alpine AS node-builder

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts

COPY resources/ resources/
COPY vite.config.js tailwind.config.js postcss.config.js* ./
COPY public/ public/

RUN npm run build

# ─────────────────────────────────────────────────────────────
# Stage 2: PHP-FPM – final image
# ─────────────────────────────────────────────────────────────
FROM php:8.3-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy application source
COPY --chown=www-data:www-data . .

# Copy built frontend assets from stage 1
COPY --from=node-builder --chown=www-data:www-data /app/public/build ./public/build

# Install PHP dependencies (production only)
RUN composer install --no-interaction --no-dev --optimize-autoloader \
    && php artisan config:clear

# Ensure required directories exist with correct permissions
RUN mkdir -p storage/framework/{cache/data,sessions,views} \
             storage/logs \
             storage/app/public \
             bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Copy entrypoint
COPY --chown=www-data:www-data docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

USER www-data

EXPOSE 9000
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
