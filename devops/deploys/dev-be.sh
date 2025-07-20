#!/bin/bash
mkdir -p ~/.ssh
echo 'Setup ssh'
eval "$(ssh-agent -s)"
ssh-keyscan ${DEPLOY_HOST} >> ~/.ssh/known_hosts
echo "${DEPLOY_PRIVATE_KEY}"  | ssh-add -

# sync devoops to home/scripts/ss-dev
echo 'Syncing post-deploy scripts to server'
rsync -avz \
    --delete \
    ./devops/post-deploy \
    ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BE_SCRIPTS_PATH}

cd backend

if [ ! -d "vendor" ]; then
    # Check if vendor is cached
    echo 'Vendor cache failed, installing dependencies'
    composer install --no-dev --optimize-autoloader
fi

echo '#!/bin/bash' > REVISION
# Write revision file
echo "REVISION_COMMIT='$CI_COMMIT_SHA'" >> REVISION
# Write commit date
echo "REVISION_COMMIT_DATE='$CI_COMMIT_TIMESTAMP'" >> REVISION
# Write branch name
echo "REVISION_BRANCH='$CI_COMMIT_BRANCH'" >> REVISION
# Write deployment environment
echo "REVISION_ENVIRONMENT='develop'" >> REVISION
echo "Revision file created."

echo 'Syncing project to server'

rsync -avz \
    --exclude=storage/logs/laravel.log \
    ./storage/ ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BE_PATH}/storage/

rsync -avz \
    --delete \
    --exclude=.env \
    --exclude=storage \
    --exclude=node_modules \
    --exclude=composer.phar \
    --exclude=bootstrap/cache \
    --exclude=DEPLOYED \
    . ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BE_PATH}/


# Remove the DEPLOYED file to trigger post-deploy script
rsync -avz \
    --delete \
    --exclude=.env \
    --exclude=storage \
    --exclude=node_modules \
    --exclude=composer.phar \
    --exclude=bootstrap/cache \
    . ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BE_PATH}/

echo 'Syncing storage to server'

# Sleep for 30 seconds then try to download the DEPLOYED file, if not found, retry, max retry 5 times
for i in {1..5}; do
    echo "Waiting for deployment to complete... Attempt $i"
    sleep 30
    # Use rsync to check if DEPLOYED file exists
    if rsync -avz --dry-run ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BE_PATH}/DEPLOYED ./; then
        echo "Deployment complete. DEPLOYED file found."
        # Download the DEPLOYED file
        rsync -avz ${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BE_PATH}/DEPLOYED ./DEPLOYED
        # Source the DEPLOYED file
        source ./DEPLOYED

        echo "Commit: $DEPLOYED_COMMIT"
        echo "Commit Date: $DEPLOYED_COMMIT_DATE"
        echo "Branch: $DEPLOYED_BRANCH"
        echo "Environment: $DEPLOYED_ENVIRONMENT"
        echo "Deployed Date: $DEPLOYED_DATE"
        break
    fi
done

