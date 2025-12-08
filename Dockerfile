# Dockerfile

FROM php:8.3-fpm

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip \
    sqlite3 \
    curl \
    npm \
    && docker-php-ext-install pdo pdo_sqlite

# Establecer directorio de trabajo
WORKDIR /var/www/html

# Copiar composer y dependencias
COPY composer.json composer.lock ./
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install

# Copiar todo el proyecto
COPY . .

# Instalar Tailwind como devDependency
RUN npm install tailwindcss autoprefixer postcss postcss-cli
