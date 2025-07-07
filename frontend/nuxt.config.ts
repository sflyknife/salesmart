// https://nuxt.com/docs/api/configuration/nuxt-config
const modules: string[] = [
    '@nuxt/eslint',
    '@nuxtjs/tailwindcss',
    '@pinia/nuxt',
    '@vueuse/nuxt',
]

const cdnURL: string | undefined = process.env.NUXT_CDN_URL || undefined
if (process.env.NUXTHUB_ENABLED === '1') {
    modules.push('@nuxthub/core')
}

export default defineNuxtConfig({
    devtools: { enabled: true },
    modules,
    // postcss: {
    //     plugins: {
    //         tailwindcss: {},
    //         autoprefixer: {},
    //     },
    // },
    tailwindcss: {},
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
})
