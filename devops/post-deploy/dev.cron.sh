#!/bin/bash

PIDFILE="/var/run/shawn-huang.net/ss-dev.pid"
PROJECT_PATH="/opt/data/www/shawn-huang.net/api/ss-dev"
LOGFILE="/var/logs/www.shawn-huang.net/ss-dev-cron.log"
POST_DEPLOY_SCRIPT="/opt/data/deploy-scripts/ss-dev/post-deploy/dev.sh"

# Ensure directories exist
mkdir -p "$(dirname "$PIDFILE")"
mkdir -p "$(dirname "$LOGFILE")"

log() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') $1" >> "$LOGFILE"
}

# Check if already running
if [[ -f "$PIDFILE" ]]; then
    if kill -0 "$(cat "$PIDFILE")" 2>/dev/null; then
        # Monitor process is running ok
        exit 0
    else
        log "Stale PID file found. Removing."
        rm -f "$PIDFILE"
    fi
fi

echo $$ > "$PIDFILE"
log "Monitor started with PID $$"

trap 'log "Monitor exited with PID $$"; rm -f "$PIDFILE"; exit' EXIT

while true; do
    if [[ -f "$PROJECT_PATH/REVISION" && ! -f "$PROJECT_PATH/DEPLOYED" ]]; then
        if [[ -f "$POST_DEPLOY_SCRIPT" ]]; then
            log "Triggering post-deploy script: $POST_DEPLOY_SCRIPT"
            chown cicd:www-data -R $PROJECT_PATH/bootstrap/cache
            chown cicd:www-data -R $PROJECT_PATH/storage
            sudo -u www-data bash "$POST_DEPLOY_SCRIPT"
        else
            log "Post-deploy script not found: $POST_DEPLOY_SCRIPT"
        fi
    fi
    sleep 30
done
