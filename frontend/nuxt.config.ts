// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
    devtools: { enabled: true },
    modules: ['@nuxt/eslint', '@nuxtjs/tailwindcss'],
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
    },
})
