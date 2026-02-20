# nodejs build
FROM node:22-alpine AS node-builder
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm install
COPY . .
RUN npm run build

# setup php runtime
FROM php:8.3-cli-alpine
RUN apk add --no-cache curl sqlite-libs sqlite-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && apk del sqlite-dev \
    && rm -rf /var/cache/apk/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# install composer dependencies
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-scripts --prefer-dist

COPY . .
COPY --from=node-builder /app/public/build public/build/

# optimize autoloader and set permissions
RUN composer dump-autoload --optimize \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 storage bootstrap/cache

# setup entrypoint
COPY docker-entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# run entrypoint
EXPOSE 8000
ENTRYPOINT ["/entrypoint.sh"]
