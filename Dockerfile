FROM php:8.1-apache

# Instalar extensiones necesarias para Laravel (compatible con MySQL y PostgreSQL)
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libpq-dev \
    && docker-php-ext-install pdo_mysql pdo_pgsql mbstring zip gd bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Activar mod_rewrite y apuntar Apache a la carpeta /public de Laravel
RUN a2enmod rewrite \
    && sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Instalar dependencias de PHP y dar permisos a carpetas de Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

# Adaptar el puerto de Render, correr migraciones y arrancar Apache
CMD bash -c 'PORT=${PORT:-80}; sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf && sed -i "s/:80>/:$PORT>/g" /etc/apache2/sites-available/000-default.conf && php artisan config:clear && php artisan migrate --force && exec apache2-foreground'