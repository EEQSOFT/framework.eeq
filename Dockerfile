FROM php:8.4-apache

# Apache
RUN a2enmod rewrite

# System packages
RUN apt-get update && apt-get install -y \
    cron \
    libicu-dev \
    libzip-dev \
    ca-certificates \
    curl \
    firefox-esr

# PHP Extensions
RUN docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql \
    intl \
    zip

RUN docker-php-ext-enable \
    mysqli \
    pdo \
    pdo_mysql

# Geckodriver for Selenium
RUN curl -L \
    https://github.com/mozilla/geckodriver/releases/download/v0.30.0/geckodriver-v0.30.0-linux64.tar.gz \
    | tar xz -C /usr/local/bin

# Cleaning
RUN apt-get purge -y curl ca-certificates \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer/composer:latest-bin \
    /composer \
    /usr/bin/composer

# Start Apache + Cron
CMD (cron -f -l 8 &) && apache2-foreground
