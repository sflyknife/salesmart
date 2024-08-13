import type { ICookie } from 'cookie-universal'
import Cookie from 'cookie-universal'
import type { NuxtSSRContext } from '#app'

export const universalCookies = (ssrContext?: NuxtSSRContext): ICookie => {
    const { req, res } = ssrContext?.event?.node || {
        req: undefined,
        res: undefined,
    }

    return Cookie(req, res)
}
