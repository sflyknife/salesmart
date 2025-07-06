export NUXTHUB_ENABLED=1
npm install -g corepack@latest
corepack enable pnpm
pnpm config set store-dir .pnpm-store
pnpm install --ignore-scripts
pnpm codegen
cd frontend
pwd
# pnpm nuxthub deploy --env $NUXT_HUB_ENVIRONMENT