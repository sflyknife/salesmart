#!/bin/bash
mkdir -p ~/.ssh
echo 'Setup ssh'
eval "$(ssh-agent -s)"
ssh-keyscan ${DEPLOY_HOST} >> ~/.ssh/known_hosts
echo "${SHNET_PRIVATE_KEY}"  | ssh-add -
cd backend
echo 'Syncing to server'

if [ -z "vendor" ]; then
  echo 'Vendor directory not found'
  exit 1
fi

rsync -avz \
    --delete \
    --exclude=.env \
    --exclude=storage \
    --exclude=node_modules \
    --exclude=composer.phar \
    --exclude=bootstrap/cache \
    . ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/

rsync -a \
    --delete \
    --exclude=storage/logs/laravel.log \
    ./storage/ ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/storage/
