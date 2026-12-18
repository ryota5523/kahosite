# Build the Laravel Vite assets.
FROM node:24-bookworm-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
ENV PUPPETEER_SKIP_DOWNLOAD=true \
    CHROMEDRIVER_SKIP_DOWNLOAD=true
RUN npm ci

COPY . .
RUN npm run build


# Run Laravel with FrankenPHP on Vercel's Container runtime.
FROM dunglas/frankenphp:1-php8.3-bookworm AS runtime

WORKDIR /app

RUN apt-get update \
    && apt-get install -y --no-install-recommends chromium chromium-driver \
    && rm -rf /var/lib/apt/lists/* \
    && install-php-extensions \
        pdo_mysql \
        mbstring \
        curl \
        intl \
        zip \
        bcmath \
        pcntl \
        sockets \
        sysvsem \
        opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
# Panther is currently listed under require-dev but is used by production
# controllers, so install the locked development dependencies until it is
# promoted to require and the lock file is regenerated.
RUN composer install \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --no-scripts

COPY . .
COPY --from=frontend /app/public/build ./public/build

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=80 \
    PANTHER_NO_SANDBOX=1 \
    PANTHER_CHROME_BINARY=/usr/bin/chromium \
    PANTHER_CHROME_DRIVER_BINARY=/usr/bin/chromedriver

RUN mkdir -p \
      storage/framework/cache/data \
      storage/framework/sessions \
      storage/framework/views \
      storage/logs \
      bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache \
    && composer dump-autoload --optimize --no-interaction

COPY Caddyfile.vercel /etc/caddy/Caddyfile

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
