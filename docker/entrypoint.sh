#!/usr/bin/env bash
set -e

mkdir -p /var/www/html/templates_c /var/www/html/cache
chown -R www-data:www-data /var/www/html/templates_c /var/www/html/cache
chmod -R 775 /var/www/html/templates_c /var/www/html/cache

exec apache2-foreground
