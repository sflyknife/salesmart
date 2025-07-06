npm install -g corepack@latest
corepack enable pnpm
pnpm config set store-dir .pnpm-store
pnpm install --ignore-scripts
pnpm codegen
cd frontend
pnpm nuxt build --preset aws-lambda
cd .output
zip -r function.zip .
aws lambda update-function-code --function-name "$AWS_LAMBDA_FUNCTION_NAME" --zip-file fileb://function.zip