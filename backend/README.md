# Sale Smart Backend

The backend is Sale Smart's GraphQL API. It handles customer accounts, authentication and permissions, the product catalog, inventory, shopping carts, orders, payments, refunds, and notifications. It also supports business administration for clients, services, timesheets, invoices, and reports, plus AI product enquiries and product creation.

## Tech stack

- PHP 8.4+ and Laravel 12 with Eloquent ORM.
- Lighthouse 6 for GraphQL and GraphiQL for exploring the API.
- PostgreSQL, including the `uuid-ossp` extension created by migrations.
- Redis through PhpRedis for caching and sessions; database-backed Laravel queues.
- JWT access and refresh tokens through `firebase/php-jwt`.
- Stripe's PHP SDK for NZD payments and refunds, and Anthropic for AI requests.
- Laravel filesystem storage with local, Amazon S3, and Cloudflare R2 configurations.
- Composer for dependencies and PHPUnit 11 for tests.
- PHP CS Fixer for PHP style checks, and Prettier for GraphQL formatting.

The [Nuxt frontend](../frontend/README.md) consumes this API. Source paths below are relative to the repository root:

| Purpose | Source path |
| --- | --- |
| GraphQL definitions | [backend/graphql/](graphql/) |
| GraphQL resolvers | [backend/app/GraphQL/](app/GraphQL/) |
| Integration services | [backend/app/Services/](app/Services/) |

## Run locally

### Requirements and services

Install PHP 8.4+, Composer 2, Laravel's required PHP extensions, `pdo_pgsql`, and the `redis` extension. A PostgreSQL database and Redis server must be available.

To use the bundled services, run this from the repository root:

```bash
docker compose -f container/docker-compose.yaml up -d postgres redis
```

This starts PostgreSQL 14 on port `5432` and Redis on port `6379`. Match your backend connection settings to your local services; for Docker, use the PostgreSQL settings in `container/docker-compose.yaml`. The database user must be able to create the `uuid-ossp` extension. The PHP application runs on the host.

### Install dependencies

From the repository root:

```bash
cd backend
cp env.example .env
composer install
```

The template is `env.example`, without a leading dot. Copy it only when creating a new local environment. All remaining backend commands run from `backend/`.

### Environment configuration

The template contains `${...}` placeholders for deployment variables. Replace the corresponding entries in `.env` with concrete local values before running Artisan commands:

Replace the `<...>` placeholders below with your local database settings. Keep credential values in your untracked `.env` file.

```dotenv
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000
AUTH_GUARD=api

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE="<local-database>"
DB_USERNAME="<local-database-user>"
DB_PASSWORD="<local-database-password>"
DB_SCHEMA=public

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=database

FILESYSTEM_DISK=local
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com

JWT_SECRET=
JWT_REFRESH_SECRET=
JWT_ISS=sale-smart
JWT_ALG=HS256
JWT_ACCESS_TOKEN_TTL=900
JWT_REFRESH_TOKEN_TTL=604800
```

Leave the application key and both JWT secrets empty on first setup; the commands below generate them. PostgreSQL is required by the existing migrations, which use PostgreSQL-specific SQL.

Configure integrations when you need their features:

| Feature | Environment settings |
| --- | --- |
| Payments and refunds | Set `STRIPE_SECRET_KEY` to a Stripe test secret key. Set the matching publishable key as `VITE_STRIPE_PUBLIC_KEY` in the frontend. |
| AI enquiries and product generation | Set `ANTHROPIC_API_KEY`. Use `ANTHROPIC_FAST_MODEL` and `ANTHROPIC_ACCURATE_MODEL` to select models available to your account; these are the model settings read by the service. |
| Email | `MAIL_MAILER=log` writes messages to `storage/logs/laravel.log`. For SMTP, configure the template's `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, and sender settings. |
| Local uploads | Keep `FILESYSTEM_DISK=local`, run `storage:link`, and set the frontend's `VITE_ASSET_URL=http://localhost:8000`. Uploaded image paths are served under `/images`. |
| Object storage | Select `FILESYSTEM_DISK=s3` or `r2` and configure the matching variables in `config/filesystems.php`. Set the frontend asset URL to the public storage URL. |

### Initialize and start the API

```bash
php artisan key:generate
php artisan jwt:keygen
php artisan migrate
php artisan storage:link
php artisan serve --host=localhost --port=8000
```

Run the key generation commands once for a new environment. `jwt:keygen` requires both JWT secrets to be empty and appends newly generated values to `.env`.

- GraphQL endpoint: <http://localhost:8000/graphql>
- GraphiQL explorer: <http://localhost:8000/graphiql>
- Health endpoint: <http://localhost:8000/up>

The API must remain available when the frontend generates code from the live schema. Follow the [frontend setup](../frontend/README.md#run-locally) to run the web application.

### Initial data and accounts

`php artisan migrate` creates system roles, permissions, tax codes, and a development administrator record. Use `php artisan tinker` to set that account's email and password for your local environment before signing in, using Laravel's `Hash::make` to hash the password. Keep sign-in details private. Customers can register through `/register`, and products, categories, warehouses, and other business data can be added through the frontend dashboard.

Optional sample customers can be created with:

```bash
php artisan db:seed
```

The seeder creates ten customer users; it does not populate a product catalog.

### Queue worker (optional)

The default queue connection is `database`. If you use queued jobs, run a worker in a separate terminal:

```bash
php artisan queue:work
```

If you change `.env` after caching configuration, run `php artisan config:clear`. Restart the API and worker after changing their environment settings.

## Deployment to a web host

The [GitLab CI/CD pipeline](../.gitlab-ci.yml) deploys the Laravel API to a PHP web host through the `dev_deploy_api` job. For relevant changes on `develop`, it runs [devops/deploys/dev-be.sh](../devops/deploys/dev-be.sh) to transfer the application and post-deployment scripts over SSH using rsync.

Configure these CI/CD variables for the target host:

| Variable | Purpose |
| --- | --- |
| `DEPLOY_HOST` | SSH hostname of the web host |
| `DEPLOY_USER` | SSH deployment user |
| `DEPLOY_PRIVATE_KEY` | SSH private key used by the deployment job |
| `DEPLOY_BE_PATH` | Application destination on the host |
| `DEPLOY_BE_SCRIPTS_PATH` | Destination for the post-deployment scripts |

The host needs PHP, PostgreSQL and Redis access, its own application `.env`, and a web server serving the application's `public/` directory. Set the project, script, and log paths in [dev.cron.sh](../devops/post-deploy/dev.cron.sh) and [dev.sh](../devops/post-deploy/dev.sh) for your host. The monitor detects a new `REVISION`, runs the post-deployment script to clear Laravel configuration and cache and apply migrations, then records completion in `DEPLOYED`.

The Nuxt frontend has separate [AWS Lambda and Cloudflare Workers deployment workflows](../frontend/README.md#deployment).

## Code quality

PHP CS Fixer uses the repository's [.php-cs-fixer.php](../.php-cs-fixer.php), which applies PER Coding Style and custom spacing and alignment rules to backend PHP files. After `composer install`, check formatting from the repository root:

```bash
php backend/vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.php --dry-run --diff --using-cache=no
```

Remove `--dry-run` to apply the formatting changes. Laravel Pint is also installed as a development dependency; the project's custom PHP formatting configuration is maintained in PHP CS Fixer.

Backend GraphQL documents use [backend/.prettierrc](.prettierrc). After installing pnpm workspace dependencies, check them from `backend/`:

```bash
pnpm exec prettier --check "graphql/**/*.graphql"
```

The root Husky hook runs lint-staged before commits. The backend's nearest configuration, [backend/.lintstagedrc](.lintstagedrc), formats staged GraphQL documents with Prettier. Run the PHP CS Fixer command above for backend PHP style checks. Shared editor settings are defined in [.editorconfig](../.editorconfig).

## Tests

The test suite is configured in `phpunit.xml`. Review `.env.testing` and point it at a separate PostgreSQL test database and your local Redis service. Configure application and JWT keys for that environment as well. Tests override cache and session storage to arrays, mail to an array transport, and the queue to synchronous execution.

```bash
php artisan migrate --env=testing
php artisan test
```

## Useful commands

| Command | Purpose |
| --- | --- |
| `php artisan migrate` | Apply pending database migrations |
| `php artisan storage:link` | Create public links for local files and images |
| `php artisan lighthouse:validate-schema` | Validate the GraphQL schema |
| `php artisan lighthouse:clear-cache` | Clear the Lighthouse schema cache after schema changes |
| `php artisan config:clear` | Clear cached environment configuration |

The customer interface is served by Nuxt. The backend's Vite scripts are for Laravel assets and are not needed to run the GraphQL API and Nuxt application.
