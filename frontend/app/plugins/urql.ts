import type { SSRData } from '@urql/vue'
import { createClient, fetchExchange, ssrExchange } from '@urql/vue'

import { defineNuxtPlugin, useRuntimeConfig } from '#app'
import { cacheExchange as graphCacheExchange } from '@urql/exchange-graphcache'
import { makeDefaultStorage } from '@urql/exchange-graphcache/default-storage'
import { ref } from 'vue'
import type { GraphCacheConfig } from '~~/graphql/types'
import { createAuthExchange } from '~/utils/urqlAuthExchange'

// import { createAuthExchange } from './authExchange'

const ssrKey = '__URQL_DATA__'

export default defineNuxtPlugin((nuxt) => {
    const { vueApp } = nuxt
    const config = useRuntimeConfig()

    const ssr = ssrExchange({
        isClient: import.meta.client,
        initialState: import.meta.server
            ? (nuxt.payload[ssrKey] as SSRData)
            : undefined,
    })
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
        keys: {
            Profile: (data) => data.userId!.toString(),
            AIResponse: () => null,
            AIReportEntry: () => null,
            ProductEnquiryResponse: () => null,
            PaginatorInfo: () => null,
        },
        resolvers: {},
        storage: defaultStorage,
    }
    const cache = graphCacheExchange(cacheConfig)
    const accessTokenCookie = useCookie('access_token')
    const refreshTokenCookie = useCookie('refresh_token')

    const client = createClient({
        url: config.public.GRAPHQL_ENDPOINT,
        exchanges: [
            cache,
            createAuthExchange(accessTokenCookie, refreshTokenCookie),
            ssr, // Add `ssr` in front of the `fetchExchange`
            // createAuthExchange(nuxt.ssrContext),
            fetchExchange,
        ],
    })

    nuxt.provide('urql', client)
    vueApp.provide('$urql', ref(client))
})
