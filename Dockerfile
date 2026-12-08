# Web server image for Papa's Pizzeria (PHP + Apache).
FROM php:8.2-apache

# PHP needs the MySQL driver. cURL (for Stripe) is already included in this image.
RUN docker-php-ext-install pdo pdo_mysql

# Use the production PHP settings: errors are logged, not shown to visitors.
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html/uploaded_img

# Hosts like Railway tell the app which port to listen on through $PORT.
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
