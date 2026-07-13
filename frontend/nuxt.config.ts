// https://nuxt.com/docs/api/configuration/nuxt-config
const cdnURL: string | undefined = process.env.NUXT_CDN_URL || undefined
const isProd = process.env.NODE_ENV === 'production'

export default defineNuxtConfig({
    compatibilityDate: '2025-12-10',
    devtools: { enabled: !isProd },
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
    runtimeConfig: {
        public: {
            GRAPHQL_ENDPOINT: process.env.VITE_GRAPHQL_ENDPOINT,
            ASSET_URL_PREFIX: process.env.VITE_ASSET_URL,
            STRIPE_PUBLIC_KEY: process.env.VITE_STRIPE_PUBLIC_KEY,
        },
    },
    app: {
        head: {
            charset: 'utf-8',
            viewport: 'width=device-width, initial-scale=1, maximum-scale=1',
            link: [
                {
                    rel: 'icon',
                    type: 'image/x-icon',
                    href: `${cdnURL || ''}/favicon.ico`,
                },
                {
                    rel: 'apple-touch-icon',
                    sizes: '180x180',
                    href: `${cdnURL || ''}/apple-touch-icon.png`,
                },
                {
                    rel: 'manifest',
                    href: `${cdnURL || ''}/site.webmanifest`,
                },
                {
                    rel: 'icon',
                    type: 'image/png',
                    sizes: '96x96',
                    href: `${cdnURL || ''}/favicon-96x96.png`,
                },
            ],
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
            drop:
                process.env.NODE_ENV === 'production'
                    ? ['console', 'debugger']
                    : [],
        },
        define: {
            __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: !isProd,
        },
        optimizeDeps: {
            include: [
                '@mdi/js',
                '@urql/exchange-auth',
                '@urql/exchange-graphcache',
                '@urql/exchange-graphcache/default-storage',
                'cookie-universal', // CJS
                'dayjs', // CJS
                'dayjs/plugin/localizedFormat.js', // CJS
                'graphql-tag',
            ],
        },
    },
    sourcemap: {
        server: !isProd,
        client: !isProd,
    },
})
