FROM dunglas/frankenphp:1-php8.2-bookworm

WORKDIR /app

RUN install-php-extensions \
    pdo_mysql \
    mysqli \
    gd \
    mbstring \
    fileinfo \
    exif \
    zip \
    opcache

COPY Caddyfile /etc/caddy/Caddyfile

COPY . /app

ENV PORT=80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
