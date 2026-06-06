FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    unzip \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql\
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -i 's|/var/www/html|/var/www/html/public|g' \
        /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|/var/www/html|/var/www/html/public|g' \
        /etc/apache2/apache2.conf \
    && sed -i 's/AllowOverride None/AllowOverride All/g' \
        /etc/apache2/apache2.conf

RUN a2enmod rewrite

RUN echo 'SetEnv DB_DRIVER mysql\nSetEnv DB_HOST db\nSetEnv DB_NAME pco_site\nSetEnv DB_USER pco_user\nSetEnv DB_PASS pco_pass' > /etc/apache2/conf-available/env.conf \
    && a2enconf env

COPY . /var/www/html

WORKDIR /var/www/html

RUN composer install --no-dev --optimize-autoloader

RUN rm -f /var/www/html/database/database.sqlite \
    && touch /var/www/html/database/database.sqlite \
    && chown -R www-data:www-data /var/www/html/database \
    && chmod 775 /var/www/html/database \
    && chmod 664 /var/www/html/database/database.sqlite

EXPOSE 80