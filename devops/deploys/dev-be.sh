#!/bin/bash
mkdir -p ~/.ssh
echo 'Setup ssh'
eval "$(ssh-agent -s)"
ssh-keyscan ${DEPLOY_HOST} >> ~/.ssh/known_hosts
echo "${SHNET_PRIVATE_KEY}"  | ssh-add -

# sync devoops to home/scripts/ss-dev
echo 'Syncing post-deploy scripts to server'
rsync -avz \
    --delete \
    ./devops/post-deploy \
    ${DEPLOY_USER}@${DEPLOY_HOST}:/home/${DEPLOY_USER}/scripts/ss-dev/

cd backend

if [ ! -d "vendor" ]; then
    # Check if vendor is cached
    composer install --no-dev --optimize-autoloader
fi

echo '#!/bin/bash' > REVISION
# Write revision file
echo "export COMMIT='$(git rev-parse HEAD)'" > REVISION
# Write commit date
echo "export COMMIT_DATE='$(git log -1 --format=%cd --date=iso)'" >> REVISION
# Write branch name
echo "export BRANCH='$(git rev-parse --abbrev-ref HEAD)'" >> REVISION
# Write deployment environment
echo "export ENVIRONMENT='develop'" >> REVISION
echo "Revision file created."

echo 'Syncing project to server'

rsync -avz \
    --exclude=storage/logs/laravel.log \
    ./storage/ ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/storage/

rsync -avz \
    --delete \
    --exclude=.env \
    --exclude=storage \
    --exclude=node_modules \
    --exclude=composer.phar \
    --exclude=bootstrap/cache \
    . ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/

echo 'Syncing storage to server'

# Sleep for 30 seconds then try to download the DEPLOYED file, if not found, retry, max retry 5 times
for i in {1..5}; do
    echo "Waiting for deployment to complete... Attempt $i"
    sleep 30
    # Use rsync to check if DEPLOYED file exists
    if rsync -avz --dry-run ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/DEPLOYED ./; then
        echo "Deployment complete. DEPLOYED file found."
        # Download the DEPLOYED file
        rsync -avz ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_PATH}/DEPLOYED ./DEPLOYED
        # Source the DEPLOYED file
        source ./DEPLOYED

        echo "Commit: $COMMIT"
        echo "Commit Date: $COMMIT_DATE"
        echo "Branch: $BRANCH"
        echo "Environment: $ENVIRONMENT"
        echo "Deployed Date: $DEPLOYED_DATE"
        break
    fi
done

