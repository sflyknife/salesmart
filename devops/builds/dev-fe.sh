pnpm install --ignore-scripts
pnpm codegen
cd frontend
pnpm nuxt build --preset aws-lambda
# cd .output
# zip -r function.zip .
