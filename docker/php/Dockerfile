FROM php:8.3-fpm

# Arguments defined in docker-compose.yml
ARG user
ARG uid

WORKDIR /var/www

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Create system user to run Composer and Symfony commands
RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

RUN chown -R www-data:www-data /var/www

# Copy composer files and install dependencies
COPY --chown=www-data:www-data composer.json composer.lock ./
USER www-data
RUN composer install --no-scripts --no-autoloader
USER root

# Copy project files
COPY --chown=www-data:www-data . .

# Run composer scripts
USER www-data
RUN composer dump-autoload --optimize && \
    composer run-script post-install-cmd
USER root

# Set permissions, this is a bit redundant now but good to keep for clarity
RUN chown -R www-data:www-data /var/www

USER $user