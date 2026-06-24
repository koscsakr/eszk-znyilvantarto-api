FROM php:8.5-fpm

# Rendszerfüggőségek telepítése
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev

# Gyorsítótár ürítése
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# PHP kiterjesztések telepítése
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# A legfrissebb Composer másolása a konténerbe
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

EXPOSE 9000
CMD ["php-fpm"]