#!/bin/bash

touch success.txt
cp /home/site/ext/composer.phar /usr/local/bin/composer
cp /home/site/wwwroot/nginx_config /etc/nginx/sites-available/default

cd "$(dirname "$0")"


compose install
rm -rf .env
cp env.example .env
php artisan migrate

# Clear caches
php artisan cache:clear
php artisan config:clear

# Change storage permissions
chmod 775 -R storage

service nginx reload