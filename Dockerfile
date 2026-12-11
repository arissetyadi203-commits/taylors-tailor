FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p /var/www/html/assets/uploads/products \
    && chown -R www-data:www-data /var/www/html/assets/uploads \
    && sed -i 's/\r$//' /var/www/html/tools/docker-entrypoint.sh \
    && chmod +x /var/www/html/tools/docker-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/var/www/html/tools/docker-entrypoint.sh"]
