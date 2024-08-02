import type { Client } from '@urql/vue'
export { default } from './urql/plugin'

declare module '#app' {
    interface NuxtApp {
        $urql: Client
    }
}
