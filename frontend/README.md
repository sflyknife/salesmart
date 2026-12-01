# Sale Smart Frontend

The frontend is Sale Smart's web storefront and administration dashboard. Customers can browse and search products, ask AI product questions, manage their cart, check out with Stripe, review purchases, track orders, and request refunds. The dashboard provides product, inventory, customer, staff, order, reporting, and business management screens.

## Tech stack

- Nuxt 4, Vue 3, and TypeScript, with server rendering for storefront pages and client rendering for dashboard, cart, checkout, and order pages.
- Tailwind CSS 3 for styling, Pinia for state, and VueUse for browser utilities.
- URQL and Graphcache for GraphQL requests, authentication exchanges, and caching.
- GraphQL Code Generator for API types and Vue query/mutation hooks.
- Stripe.js for card payments, Apache ECharts for charts, and Day.js for dates.
- pnpm for dependencies and scripts, ESLint for Vue and TypeScript checks, and Prettier with Tailwind CSS class sorting for formatting.
- Husky and lint-staged for pre-commit checks, with shared editor settings from EditorConfig.

The API is maintained in the [backend](../backend/README.md). Source paths below are relative to the repository root:

| Purpose | Source path |
| --- | --- |
| Pages and routes | [frontend/app/pages/](app/pages/) |
| Vue components | [frontend/app/components/](app/components/) |
| Composables | [frontend/app/composables/](app/composables/) |
| Pinia stores | [frontend/app/stores/](app/stores/) |
| Nuxt plugins | [frontend/app/plugins/](app/plugins/) |
| GraphQL operations and generated files | [frontend/graphql/](graphql/) |

## Run locally

### Requirements

- Node.js 22.12+ on the 22.x line, or 24.11+ on the 24.x line.
- pnpm 10.25.0, pinned by the repository root's `packageManager` setting.
- A running Sale Smart backend, normally at `http://localhost:8000`. Complete the [backend setup](../backend/README.md#run-locally) first.

### Install dependencies

Install from the repository root so pnpm uses the shared workspace and lockfile:

```bash
corepack enable pnpm
pnpm install
cd frontend
cp .env.example .env
```

Copy the environment template only on first setup. Run the remaining commands from `frontend/`.

### Configure the environment

Set the following values in `.env`:

```dotenv
VITE_GRAPHQL_ENDPOINT=http://localhost:8000/graphql
VITE_ASSET_URL=http://localhost:8000
CODEGEN_INTROSPECTION_ENDPOINT=http://localhost:8000/graphql
CODEGEN_WITH_INTROSPECTION=true
```

| Variable | Purpose |
| --- | --- |
| `VITE_GRAPHQL_ENDPOINT` | GraphQL endpoint used by the application in both browser and server rendering. |
| `VITE_ASSET_URL` | Base URL prepended to uploaded image paths. Use the backend URL for local storage, without a trailing slash. |
| `VITE_STRIPE_PUBLIC_KEY` | Stripe publishable key for checkout. Use a test key paired with the backend's `STRIPE_SECRET_KEY`. |
| `CODEGEN_INTROSPECTION_ENDPOINT` | Schema source for code generation. This must be set explicitly; codegen does not fall back to `VITE_GRAPHQL_ENDPOINT`. |
| `CODEGEN_WITH_INTROSPECTION` | Set to `true` to also write `graphql/introspection.json` during generation. |
| `NUXT_CDN_URL` | Optional CDN base URL for Nuxt assets. Leave unset for local development. |

Only the Stripe publishable key belongs in the frontend. Configure Stripe secret and Anthropic API keys in the backend. AI features use the backend's Anthropic integration.

### Generate GraphQL types and hooks

With the backend running and GraphQL introspection enabled:

```bash
pnpm codegen
```

This generates `graphql/types.ts` and operation-specific `*.hook.ts` files used throughout the app. These TypeScript files are ignored by Git, so generate them after a fresh checkout and after changing GraphQL operations or the API schema.

To generate without a live API, use the checked-in schema snapshot instead:

```bash
CODEGEN_INTROSPECTION_ENDPOINT=graphql/introspection.json CODEGEN_WITH_INTROSPECTION=false pnpm codegen
```

The snapshot must match the operations being generated. Refresh it against the running backend with `CODEGEN_WITH_INTROSPECTION=true` when the schema changes. The application still needs a reachable API for its data.

### Start the development server

```bash
pnpm dev
```

Open <http://localhost:3000>. Use `/login` for sign-in, `/register` for a new customer account, and `/dashboard` for account and administration screens. Follow the [backend account setup](../backend/README.md#initial-data-and-accounts) to configure local administrator access.

Restart the development server after changing `.env`.

## Production build

Configure the API, asset URL, and Stripe publishable key for the target environment, and generate GraphQL code before building:

```bash
pnpm codegen
pnpm build
```

Preview the build locally:

```bash
pnpm preview
```

For a Node server build, run the generated server from `frontend/`:

```bash
node .output/server/index.mjs
```

Nuxt loads `.env` during development and build. When running the built server directly, supply environment variables through the process environment. The public runtime overrides are `NUXT_PUBLIC_GRAPHQL_ENDPOINT`, `NUXT_PUBLIC_ASSET_URL_PREFIX`, and `NUXT_PUBLIC_STRIPE_PUBLIC_KEY`.

From the repository root, `pnpm dev`, `pnpm codegen`, and `pnpm build` forward to this frontend package. Use `pnpm preview` or the generated server command from `frontend/` to run the build output.

## Deployment

The repository includes scripts and a [GitLab CI/CD pipeline](../.gitlab-ci.yml) for deploying the Nuxt frontend to AWS Lambda, a web host for static assets, and Cloudflare Workers.

| Target | Scripts and pipeline jobs |
| --- | --- |
| AWS Lambda | On relevant changes to `develop`, `dev_build_frontend` runs [devops/builds/dev-fe.sh](../devops/builds/dev-fe.sh) with the `aws-lambda` preset and packages `.output/server` as `function.zip`. `dev_deploy_to_lambda` uploads it to the configured Lambda function. |
| Web host | The `dev_deploy_to_static` job uploads `.output/public/` from the same development build to the configured web host over SSH using rsync. These files supply the static assets for the Lambda frontend. |
| Cloudflare Workers | The manual `staging_frontend_deploy` job on `main` runs [devops/deploys/staging-fe.sh](../devops/deploys/staging-fe.sh), builds with the `cloudflare-module` preset, and runs `wrangler deploy --env=preview`. Worker and asset settings are in [wrangler.jsonc](wrangler.jsonc). |

The Lambda pipeline uses `AWS_LAMBDA_ACCESS_KEY_ID`, `AWS_LAMBDA_SECRET_ACCESS_KEY`, `AWS_LAMBDA_REGION`, and `AWS_LAMBDA_FUNCTION_NAME`. The static asset deployment uses `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_PRIVATE_KEY`, and `DEPLOY_STATIC_PATH`. Cloudflare deployment requires account authentication in the CI/CD environment and uses the Wrangler `preview` configuration.

Provide the frontend's [environment settings](#configure-the-environment) in CI/CD for the target API, uploaded assets, Stripe publishable key, and GraphQL schema source. These builds generate GraphQL code before compiling Nuxt. The Laravel API is deployed separately through the [backend web host workflow](../backend/README.md#deployment-to-a-web-host).

## Code quality

ESLint uses Nuxt's configuration plus project rules for unused imports and variables, Vue attribute ordering, and Prettier formatting. Its configuration is [frontend/eslint.config.mjs](eslint.config.mjs); generated TypeScript files under `frontend/graphql/` are ignored.

Prettier settings live in [frontend/.prettierrc](.prettierrc), including the plugin that sorts Tailwind CSS classes. Editor whitespace and line endings follow the repository's [.editorconfig](../.editorconfig).

After installing dependencies, run these checks from `frontend/`:

```bash
pnpm exec eslint .
pnpm exec prettier --check "app/**/*.{vue,ts,js}" "graphql/**/*.graphql"
```

Use `eslint --fix` or `prettier --write` with the same file targets to apply fixes. The root Husky pre-commit hook runs lint-staged; [frontend/.lintstagedrc](.lintstagedrc) configures ESLint and Prettier for staged Vue and TypeScript files, and Prettier for staged SCSS and GraphQL files.

There is currently no frontend test script or test suite checked into this package.
