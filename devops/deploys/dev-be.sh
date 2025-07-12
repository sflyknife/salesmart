#!/bin/bash
mkdir -p ~/.ssh
echo 'Setup ssh'
eval "$(ssh-agent -s)"
ssh-keyscan ${DEPLOY_HOST} >> ~/.ssh/known_hosts
echo "${SHNET_PRIVATE_KEY}"  | ssh-add -
cd backend

if [ ! -d "vendor" ]; then
    # Check if vendor is cached
    composer install --no-dev --optimize-autoloader
fi

echo 'Syncing to server'
rsync -avz \
    --delete \
    --exclude=.env \
    --exclude=storage \
    --exclude=node_modules \
    --exclude=composer.phar \
    --exclude=bootstrap/cache \
    . ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/

rsync -avz \
    --exclude=storage/logs/laravel.log \
    ./storage/ ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/storage/
