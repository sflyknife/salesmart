// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
    devtools: { enabled: true },
    modules: [
        '@nuxt/eslint',
        '@nuxtjs/tailwindcss',
        '@pinia/nuxt',
        '@vueuse/nuxt',
    ],
    postcss: {
        plugins: {
            tailwindcss: {},
            autoprefixer: {},
        },
    },
    build: {
        transpile: ['@urql/vue'],
    },
    srcDir: 'src/',
    runtimeConfig: {
        app: {
            GRAPHQL_ENDPOINT: process.env.VITE_GRAPHQL_ENDPOINT,
        },
        public: {
            ASSET_URL_PREFIX: process.env.VITE_ASSET_URL,
            STRIPE_PUBLIC_KEY: process.env.VITE_STRIPE_PUBLIC_KEY,
        },
    },
    app: {
        head: {
            bodyAttrs: {
                class: 'bg-gray-100 dark:bg-gray-900',
            },
        },
        pageTransition: { name: 'page', mode: 'out-in' },
    },
    routeRules: {
        '/dashboard/**': {
            ssr: false,
        },
        '/dashboard': {
            ssr: false,
        },
        '/shopping-cart': {
            ssr: false,
        },
        '/checkout': {
            ssr: false,
        },
        '/order/**': {
            ssr: false,
        },
    },
    nitro: {
        preset: 'azure',
    },
    vite: {
        esbuild: {
            drop: ['console', 'debugger'],
        },
    },
})
