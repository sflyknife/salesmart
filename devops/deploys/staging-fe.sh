export NUXTHUB_ENABLED=1
pnpm install --ignore-scripts
pnpm codegen
cd frontend
pnpm nuxthub deploy --env $NUXT_HUB_ENVIRONMENT