// https://nuxt.com/docs/api/configuration/nuxt-config
const cdnURL: string | undefined = process.env.NUXT_CDN_URL || undefined

// console.log('env', process.env)
export default defineNuxtConfig({
    devtools: { enabled: process.env.NODE_ENV !== 'production' },
    modules: [
        '@nuxt/eslint',
        '@nuxtjs/tailwindcss',
        '@pinia/nuxt',
        '@vueuse/nuxt',
    ],
    tailwindcss: {},
    build: {
        transpile: ['@urql/vue'],
    },
    srcDir: 'src/',
    runtimeConfig: {
        public: {
            GRAPHQL_ENDPOINT: process.env.VITE_GRAPHQL_ENDPOINT,
            ASSET_URL_PREFIX: process.env.VITE_ASSET_URL,
            STRIPE_PUBLIC_KEY: process.env.VITE_STRIPE_PUBLIC_KEY,
        },
    },
    app: {
        head: {
            bodyAttrs: {
                class: 'bg-gray-100 dark:bg-gray-900',
            },
            charset: 'utf-8',
            viewport: 'width=device-width, initial-scale=1, maximum-scale=1',
        },
        pageTransition: { name: 'page', mode: 'out-in' },
        cdnURL,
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
    vite: {
        esbuild: {
            drop: ['console', 'debugger'],
        },
    },
    sourcemap: {
        server: false,
        client: false,
    },
})
