# Sale Smart

Sale Smart is an AI-assisted e-commerce and business management application with a TypeScript frontend built using Nuxt 4 and Vue 3. Node.js powers server-side rendering and frontend build tooling. The customer storefront and administration dashboard integrate with a Laravel GraphQL API.

Customers can browse products and categories, ask AI product questions, manage a shopping cart, pay through Stripe, track orders, and request refunds. Administrators can manage products, stock, warehouses, shipping, customers, staff, roles, and reports. The dashboard also includes clients, services, timesheets, and invoices.

## Technical highlights

- **TypeScript application development:** reusable Vue components, Composition API composables, and Pinia state management for storefront and administration workflows.
- **Node.js and hybrid rendering:** Nuxt and Nitro provide server rendering for storefront pages, with client rendering for dashboard, cart, checkout, and order routes.
- **Typed GraphQL integration:** GraphQL Code Generator produces TypeScript types and Vue query/mutation hooks, with URQL and Graphcache handling requests, authentication exchanges, and caching.
- **Relational database development:** PostgreSQL schemas and migrations, relational modelling, foreign keys, unique constraints, indexes, and database transactions for checkout and order updates.
- **Caching and persistence:** Redis stores sessions and caches user lookups and AI responses with expiration times and user-cache invalidation. Frontend Graphcache provides normalized caching, IndexedDB persistence, and SSR state hydration.
- **Serverless delivery:** GitLab CI/CD workflows build and package the Nuxt server for AWS Lambda, publish static assets to a web host, and deploy the frontend to Cloudflare Workers.
- **Code quality automation:** ESLint, Prettier, Husky, and lint-staged support consistent TypeScript and Vue development through local checks and pre-commit formatting.

## Tech stack

| Area | Technologies |
| --- | --- |
| Frontend | TypeScript, Nuxt 4, Vue 3 Composition API, Tailwind CSS 3, VueUse |
| Runtime and rendering | Node.js, Nitro, server-side rendering, client rendering for selected routes |
| API client and state | GraphQL, URQL, Graphcache, GraphQL Code Generator, Pinia |
| Database | PostgreSQL, relational schemas, migrations, foreign keys, indexes, transactions |
| Caching and persistence | Redis application cache and sessions; Graphcache normalized cache, IndexedDB persistence, SSR hydration |
| Integrations | Stripe payments in NZD, Anthropic AI, local or S3-compatible file storage |
| Tooling | pnpm workspace, Composer, Docker Compose, PHPUnit |
| Code quality | ESLint, Prettier, PHP CS Fixer, Husky, lint-staged, EditorConfig |
| Deployment | GitLab CI/CD, AWS Lambda, SSH/rsync web hosting, Cloudflare Workers with Wrangler |
| Supporting backend | Laravel 12, Lighthouse GraphQL, Eloquent, JWT authentication, PHP 8.4+ |
| Background work | Database-backed Laravel queue configuration |

## Repository structure

```text
backend/    Laravel API, GraphQL schema, migrations, and tests
frontend/   Nuxt storefront and dashboard
container/  Docker Compose services for local development
devops/     Build and deployment scripts
mobile/     Placeholder for future mobile work
```

See the [backend guide](backend/README.md) and [frontend guide](frontend/README.md) for component-specific configuration and commands.

## Code quality

| Tool | Purpose | Configuration |
| --- | --- | --- |
| ESLint | Checks Vue and TypeScript conventions, unused imports and variables, and formatting issues. | [frontend/eslint.config.mjs](frontend/eslint.config.mjs) |
| Prettier | Formats frontend source and GraphQL documents; the frontend configuration also sorts Tailwind CSS classes. | [frontend/.prettierrc](frontend/.prettierrc), [backend/.prettierrc](backend/.prettierrc) |
| PHP CS Fixer | Applies the backend's PHP style rules, including PER Coding Style and alignment rules. | [.php-cs-fixer.php](.php-cs-fixer.php) |
| Husky and lint-staged | Run configured checks and formatters on staged files before a commit. | [.husky/pre-commit](.husky/pre-commit), [.lintstagedrc](.lintstagedrc), [frontend/.lintstagedrc](frontend/.lintstagedrc), [backend/.lintstagedrc](backend/.lintstagedrc) |
| EditorConfig | Keeps editor indentation, line endings, and whitespace settings consistent. | [.editorconfig](.editorconfig) |

The root `pnpm install` sets up Husky. The pre-commit hook runs lint-staged, which selects the nearest configuration for each staged file. See the [frontend checks](frontend/README.md#code-quality) and [backend checks](backend/README.md#code-quality) for manual linting and formatting commands.

## Deployment

The repository includes deployment scripts in `devops/` and a [GitLab CI/CD pipeline](.gitlab-ci.yml) for these hosting targets:

| Target | Deployment workflow |
| --- | --- |
| AWS Lambda | Builds the Nuxt frontend with the `aws-lambda` preset, packages the server as `function.zip`, and updates the configured Lambda function. |
| Web host | Publishes frontend static assets and the Laravel API over SSH using rsync. Backend post-deployment scripts clear caches and apply database migrations. |
| Cloudflare Workers | Builds the Nuxt frontend with the `cloudflare-module` preset and deploys through Wrangler using the `preview` environment. |

Development deployments to Lambda and the web host run from `develop` when relevant files change. The Cloudflare frontend deployment is a manual staging job on `main`. Hosting resources, credentials, destination paths, and application configuration are supplied for each environment.

See the [frontend deployment guide](frontend/README.md#deployment) and [backend deployment guide](backend/README.md#deployment-to-a-web-host) for the scripts and CI/CD settings involved.

## Run locally

### Requirements

- PHP 8.4+ and Composer 2, with Laravel's required extensions, `pdo_pgsql`, and `redis` (PhpRedis).
- Node.js 22.12+ on the 22.x line, or 24.11+ on the 24.x line, and pnpm 10.25.0, as pinned in the root `package.json`.
- PostgreSQL and Redis, installed locally or provided by Docker Compose below.
- Docker with Compose if using the bundled services. Native development works on Linux, macOS, or Windows with WSL2.

Run the commands below from the repository root unless a `cd` command says otherwise.

### 1. Start PostgreSQL and Redis

```bash
docker compose -f container/docker-compose.yaml up -d postgres redis
```

The Compose file provides PostgreSQL 14 at `127.0.0.1:5432` and Redis at `127.0.0.1:6379`. Match the backend connection settings to your local services; for Docker, use the PostgreSQL settings in `container/docker-compose.yaml`. These containers provide supporting services; PHP and Nuxt run on the host.

You can use existing local services instead by changing the backend connection settings. The database user must be able to create the `uuid-ossp` extension used by the migrations.

### 2. Install dependencies

```bash
corepack enable pnpm
pnpm install
cd backend
cp env.example .env
composer install
```

The backend template is named `env.example`, without a leading dot. Copy environment templates only on first setup to preserve existing configuration.

### 3. Configure and start the backend

Edit `backend/.env`, replacing the corresponding template entries with these local settings:

Replace the `<...>` placeholders with your local database settings before continuing. Keep credential values in your untracked `.env` file.

```dotenv
APP_ENV=local
APP_KEY=
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE="<local-database>"
DB_USERNAME="<local-database-user>"
DB_PASSWORD="<local-database-password>"
DB_SCHEMA=public
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
FILESYSTEM_DISK=local
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
JWT_SECRET=
JWT_REFRESH_SECRET=
```

Keep the template's `AUTH_GUARD=api`, Redis cache/session settings, database queue setting, and JWT options. The [backend environment guide](backend/README.md#environment-configuration) explains optional Stripe, AI, mail, and storage configuration.

From `backend/`, initialize the application and start the API:

```bash
php artisan key:generate
php artisan jwt:keygen
php artisan migrate
php artisan storage:link
php artisan serve --host=localhost --port=8000
```

Leave the API running while generating frontend GraphQL code.

### 4. Configure and start the frontend

In a second terminal, start from the repository root:

```bash
cd frontend
cp .env.example .env
```

Set these entries in `frontend/.env`:

```dotenv
VITE_GRAPHQL_ENDPOINT=http://localhost:8000/graphql
VITE_ASSET_URL=http://localhost:8000
CODEGEN_INTROSPECTION_ENDPOINT=http://localhost:8000/graphql
CODEGEN_WITH_INTROSPECTION=true
```

Add `VITE_STRIPE_PUBLIC_KEY` with your Stripe test publishable key when testing payments, paired with the backend's `STRIPE_SECRET_KEY`. AI features require backend Anthropic configuration.

Generate the API types and hooks, then start Nuxt:

```bash
pnpm codegen
pnpm dev
```

Open the app at <http://localhost:3000>. The API is at <http://localhost:8000/graphql>, GraphiQL at <http://localhost:8000/graphiql>, and the backend health endpoint at <http://localhost:8000/up>.

### 5. Sign in

Migrations create roles, permissions, and a development administrator record. Configure administrator access for your local environment using the [backend account setup](backend/README.md#initial-data-and-accounts). Customers can also register through `/register`. The initial catalog is empty; add products and supporting data through the dashboard.

With `MAIL_MAILER=log`, email output goes to `backend/storage/logs/laravel.log`.

## Common commands

| Command | Working directory | Purpose |
| --- | --- | --- |
| `pnpm dev` | Repository root | Start the Nuxt development server |
| `pnpm codegen` | Repository root | Regenerate frontend GraphQL types and hooks |
| `pnpm build` | Repository root | Build the Nuxt application |
| `pnpm preview` | `frontend/` | Preview the production build locally |
| `php artisan test` | `backend/` | Run the backend tests; see the backend guide for test environment setup |
| `docker compose -f container/docker-compose.yaml stop` | Repository root | Stop the development services |

The root pnpm scripts target the frontend. Start the Laravel API and queue worker separately. See the [frontend build instructions](frontend/README.md#production-build) for running the generated server.

