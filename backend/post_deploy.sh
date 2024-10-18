#!/bin/bash
cd "$(dirname "$0")"

compose install
rm -rf .env
mv .env.example .env
php artisan migrate

# Clear caches
php artisan cache:clear
php artisan config:clear

# Change storage permissions
chmod 775 -R storage