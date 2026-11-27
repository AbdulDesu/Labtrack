FROM php:8.4-fpm-alpine

# Build arguments agar UID/GID container sama dengan user WSL (default 1000)
ARG UID=1000
ARG GID=1000

# Install system dependencies & PHP extensions untuk Laravel + PostgreSQL
RUN apk add --no-cache \
    curl \
    git \
    unzip \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    postgresql-dev \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        pgsql \
        zip \
        intl \
        mbstring \
        bcmath \
        opcache \
    && rm -rf /var/cache/apk/*

# Ambil binary Composer terbaru dari official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Buat non-root user & arahkan PHP-FPM untuk berjalan dengan user ini
RUN addgroup -g ${GID} appgroup \
    && adduser -u ${UID} -G appgroup -s /bin/sh -D appuser \
    && sed -i "s/user = www-data/user = appuser/g" /usr/local/etc/php-fpm.d/www.conf \
    && sed -i "s/group = www-data/group = appgroup/g" /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www/html

USER appuser

EXPOSE 9000

CMD ["php-fpm"]