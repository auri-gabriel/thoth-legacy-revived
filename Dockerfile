# Use an official PHP image with Apache
FROM php:8.1-apache

# Install Composer so the image can install and validate PHP dependencies.
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Install PHP extensions required by CodeIgniter, Composer packages, and PHPUnit.
RUN apt-get update \
	&& apt-get install -y --no-install-recommends libonig-dev libxml2-dev libzip-dev \
	&& docker-php-ext-install mysqli pdo pdo_mysql mbstring xml zip \
	&& rm -rf /var/lib/apt/lists/*

# Install PHP dependencies before copying the full application to improve build reuse.
WORKDIR /var/www/html
COPY composer.json composer.lock* ./
RUN composer install --no-interaction --no-progress --prefer-dist

# Install Xdebug for step debugging and coverage. The Compose-mounted config
# enables the extension and controls its mode.
RUN pecl install xdebug

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy project files
COPY . /var/www/html/

# Set permissions (adjust as needed)
RUN chown -R www-data:www-data /var/www/html

# Expose port 80
EXPOSE 80
