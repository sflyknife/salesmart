#!/bin/bash
LOG_FILE="/var/logs/www.shawn-huang.net/ss-dev-cron.log"
PROJECT_PATH="/opt/data/www/shawn-huang.net/api/ss-dev"

log() {
    echo "$1"
    echo "$(date '+%Y-%m-%d %H:%M:%S') $1" >> "$LOG_FILE"
}

log "===========Starting post-deploy script."

cd "$PROJECT_PATH" || (log "Failed to change directory to $PROJECT_PATH" && exit 1)

# Check if vendor directory exists
if [ ! -d "vendor" ]; then
    log "Vendor directory not found. Check cicd pipeline."
    exit 1
fi

# Check if deployed already
if [ -f "DEPLOYED" ]; then
    log "Deployment already completed. Exiting."
    exit 0
fi

# CHECK REVISION.LOCK, if exists, sleep for 5 seconds and retry, max retry 5 times
for i in {1..5}; do
    if [ ! -f "REVISION.LOCK" ]; then
        log "Revision lock file ok. Continuing."
        break
    fi
    log "Retry $i: Still waiting for lock file to be removed."
    sleep 5
done

if [ -f "REVISION.LOCK" ]; then
    log "Lock file still exists after 5 retries. Exiting."
    exit 1
fi

touch REVISION.LOCK
log "Lock file created."

# Read the revision file
if [ -f "REVISION" ]; then
    source REVISION || (log "Failed to source REVISION file." && exit 1)
    log "Current commit: $REVISION_COMMIT"
else
    log "Revision file not found. Skipping commit info."
    exit 1
fi

# Check if environment matches
if [ "$REVISION_ENVIRONMENT" != "develop" ]; then
    log "Environment mismatch. Expected 'develop', got '$REVISION_ENVIRONMENT'. Exiting."
    exit 1
fi

# Clear cache and config

log "Clearing Laravel config"
php artisan config:clear | log 'Config cleared.'

log "Clearing Laravel cache"
php artisan cache:clear | log 'Cache cleared.'

# Run migrations
log "Running Laravel migrations."
php artisan migrate --force | log

# Send a notification that the deployment is complete
log "Deployment complete. Sending notification."

# Write the deployed file, commit date, commit, branch, and environment from the revision file
log "Writing deployment info to DEPLOYED file."
echo "DEPLOYED_COMMIT='$REVISION_COMMIT'" >> DEPLOYED
echo "DEPLOYED_COMMIT_DATE='$REVISION_COMMIT_DATE'" >> DEPLOYED
echo "DEPLOYED_BRANCH='$REVISION_BRANCH'" >> DEPLOYED
echo "DEPLOYED_ENVIRONMENT='$REVISION_ENVIRONMENT'" >> DEPLOYED
echo "DEPLOYED_DATE='$(date -u +'%Y-%m-%dT%H:%M:%SZ')'" >> DEPLOYED
log "Post-deploy script completed successfully."
# Remove the lock file
rm -f REVISION.LOCK
log "Lock file removed."