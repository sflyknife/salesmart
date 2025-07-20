export CI_NUXTHUB_ENABLED=1
pnpm install --ignore-scripts
pnpm codegen
cd frontend
echo "VITE_GRAPHQL_ENDPOINT='$VITE_GRAPHQL_ENDPOINT'
VITE_ASSET_URL='$VITE_ASSET_URL'
VITE_STRIPE_PUBLIC_KEY='$VITE_STRIPE_PUBLIC_KEY'
" > .env
cat .env

npx nuxi module add hub
npx nuxthub deploy --env $NUXT_HUB_ENVIRONMENT