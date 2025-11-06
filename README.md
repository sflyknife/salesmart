# Sale Smart - AI powered e-commerce platform

## Project Structure
```
- sale-smart
  - backend     # PHP + Laravel + Lighthouse + PostgreSQL
  - frontend    # Vue + Nuxt + URQL + TailwindCSS
```

## Environment Requirements
1. PHP 8.4
2. Composer
3. Node.js 22
4. PostgreSQL 15
5. Redis
6. Linux or MacOS or Windows + WSL2 (Debian)

## Setup services in docker (Optional)
You can run this project inside the container
1. 
```bash
    cd container
    docker compose up
```
 
## Setup
1. Clone the repository
2. Install dependencies
    1. Backend
```bash
    cd backend
    composer install
```
    2. Frontend

```bash
    cd frontend
    corepack enable pnpm
    pnpm install
```
3. Setup environment variables
    1. Backend

```bash
    cp env.example .env    # Modify the environment variables in .env
    php artisan key:generate
    php artisan migrate
```
    2. Run backend server

```bash
    php artisan serve       # GraphQL Codegen requires the server to be running
```
    3. Frontend

```bash
    cp .env.example .env    # Modify the environment variables in .env 
    pnpm codegen            # Generate GraphQL code
```
    4. Start frontend project

```bash
    pnpm dev
```

