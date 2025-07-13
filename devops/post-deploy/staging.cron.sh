#!/bin/bash

PIDFILE="/var/run/shawn-huang.net/ss-staging.pid"
PROJECT_PATH="/opt/data/www/shawn-huang.net/api/ss-staging"
LOGFILE="/var/logs/www.shawn-huang.net/ss-staging-cron.log"

# Ensure directories exist
mkdir -p "$(dirname "$PIDFILE")"
mkdir -p "$(dirname "$LOGFILE")"

log() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') $1" >> "$LOGFILE"
}

# Check if already running
if [[ -f "$PIDFILE" ]]; then
    if kill -0 "$(cat "$PIDFILE")" 2>/dev/null; then
        log "Already running with PID $(cat "$PIDFILE")"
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
        POST_DEPLOY_SCRIPT="$PROJECT_PATH/devops/post-deploy/staging.sh"
        if [[ -f "$POST_DEPLOY_SCRIPT" ]]; then
            log "Triggering post-deploy script: $POST_DEPLOY_SCRIPT"
            bash "$POST_DEPLOY_SCRIPT"
        else
            log "Post-deploy script not found: $POST_DEPLOY_SCRIPT"
        fi
    fi
    sleep 30
done