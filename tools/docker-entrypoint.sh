#!/bin/sh
set -eu

PORT="${PORT:-80}"

sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/assets/uploads/products
chown -R www-data:www-data /var/www/html/assets/uploads

if [ "${TT_AUTO_MIGRATE:-false}" = "true" ]; then
  php /var/www/html/tools/init_db.php
fi

exec apache2-foreground
