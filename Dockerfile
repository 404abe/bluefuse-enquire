FROM php:8.4-cli

WORKDIR /var/www/html

# System deps + SQLite dev headers (needed to compile pdo_sqlite)
RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip curl libsqlite3-dev \
    && rm -rf /var/lib/apt/lists/*

# pdo is already compiled into the base image; only pdo_sqlite needs installing
RUN docker-php-ext-install pdo_sqlite

# Node 22
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

# 1. Install PHP deps without running post-install scripts (artisan can't run yet — no .env)
# 2. Create .env and generate key so artisan is usable
# 3. dump-autoload triggers post-autoload-dump (package:discover etc.) now that artisan works
# 4. Install JS deps and build assets
RUN composer install --no-scripts --no-interaction --prefer-dist \
    && cp .env.example .env \
    && php artisan key:generate \
    && composer dump-autoload --optimize \
    && npm ci \
    && npm run build

EXPOSE 8000

CMD ["sh", "-c", "touch database/database.sqlite && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"]
