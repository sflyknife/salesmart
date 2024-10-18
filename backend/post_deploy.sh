#!/bin/bash

cp /home/site/ext/composer.phar /usr/local/bin/composer
cp /home/site/wwwroot/nginx_config /etc/nginx/sites-available/default

cd "$(dirname "$0")"


# rm -rf .env
# cp env.example .env

# # COMPOSER_ALLOW_SUPERUSER=1
# # composer install
# # php artisan migrate

# # Clear caches
# php artisan cache:clear
# php artisan config:clear

# # Change storage permissions
chmod 775 -R storage

service nginx reload

echo "$(date '+%Y-%m-%d')" > .deployed
