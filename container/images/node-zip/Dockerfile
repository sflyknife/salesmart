FROM node:22-bookworm-slim
RUN apt-get update && apt-get install -y zip
RUN npm install -g corepack@latest
RUN corepack enable pnpm
RUN pnpm config set store-dir .pnpm-store
