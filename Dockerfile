# syntax=docker/dockerfile:1

FROM php:8.5-cli

# Install system dependencies and PostgreSQL/Laravel build libraries
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    postgresql-client \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        pgsql \
        bcmath \
        intl \
        pcntl \
        zip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer (v2)
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Install Laravel Installer globally so the `laravel` CLI command is directly available
ENV COMPOSER_HOME=/usr/local/composer
ENV COMPOSER_CACHE_DIR=/tmp/composer-cache
ENV PATH="${COMPOSER_HOME}/vendor/bin:${PATH}"
RUN composer global require laravel/installer --no-interaction

WORKDIR /var/www/html

# Install PHP dependencies first for better Docker layer caching
COPY manager_site/composer.json manager_site/composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts

# Copy application source
COPY manager_site/ ./
RUN composer dump-autoload --optimize \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8000

CMD ["sh", "-c", "([ -f .env ] || cp .env.example .env) && ([ -f vendor/autoload.php ] || composer install --no-interaction --prefer-dist) && (grep -q '^APP_KEY=base64:' .env || [ -n \"$APP_KEY\" ] || php artisan key:generate --force) && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"]
