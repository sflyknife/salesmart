import type { Client } from '@urql/vue'
declare module '#app' {
    interface NuxtApp {
        $urql: Client
    }
}
