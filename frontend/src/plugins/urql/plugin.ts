import { defineNuxtPlugin, useRuntimeConfig } from '#app'
import {
    createClient,
    fetchExchange,
    ssrExchange,
    type SSRData,
} from '@urql/vue'
import { cacheExchange as graphCacheExchange } from '@urql/exchange-graphcache'
import { makeDefaultStorage } from '@urql/exchange-graphcache/default-storage'
import { ref } from 'vue'
import schema from '~~/graphql/introspection'
import type { GraphCacheConfig } from '~~/graphql/types'
import { getCookie } from 'h3'

// import { createAuthExchange } from './authExchange'

const ssrKey = '__URQL_DATA__'

export default defineNuxtPlugin((nuxt) => {
    const { vueApp } = nuxt
    const config = useRuntimeConfig()

    const ssr = ssrExchange({
        isClient: import.meta.client,
    })
    const ssrEvent = nuxt.ssrContext?.event
    const accessToken = ssrEvent ? getCookie(ssrEvent, 'access_token') : ''
    const refreshToken = ssrEvent ? getCookie(ssrEvent, 'refresh_token') : ''

    console.log('accessToken', accessToken, 'refreshToken', refreshToken)

    // when app is created in browser, restore SSR state from nuxt payload
    if (import.meta.client) {
        nuxt.hook('app:created', () => {
            ssr.restoreData(nuxt.payload[ssrKey] as SSRData)
        })
    }

    // when app has rendered in server, send SSR state to client
    if (import.meta.server) {
        nuxt.hook('app:rendered', () => {
            nuxt.payload[ssrKey] = ssr.extractData()
        })
    }

    const defaultStorage = import.meta.client
        ? makeDefaultStorage({
              maxAge: 7,
              idbName: ssrKey,
          })
        : undefined

    // use urql graphcache
    const cacheConfig: GraphCacheConfig = {
        schema,
        keys: {},
        resolvers: {},
        storage: defaultStorage,
    }
    const cache = graphCacheExchange(cacheConfig)
    console.log('config.app.GRAPHQL_ENDPOINT', config.app.GRAPHQL_ENDPOINT)

    const client = createClient({
        url: config.app.GRAPHQL_ENDPOINT,
        exchanges: [
            cache,
            ssr, // Add `ssr` in front of the `fetchExchange`
            // createAuthExchange(nuxt.ssrContext),
            fetchExchange,
        ],
    })

    nuxt.provide('urql', client)
    vueApp.provide('$urql', ref(client))
})
