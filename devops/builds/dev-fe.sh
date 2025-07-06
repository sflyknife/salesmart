npm install -g corepack@latest
corepack enable pnpm
pnpm config set store-dir .pnpm-store
pnpm install --ignore-scripts
pnpm codegen
cd frontend
pnpm nuxt build --preset aws-lambda
# cd .output
# zip -r function.zip .
