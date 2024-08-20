import type { NuxtSSRContext } from '#app'

export const readTokens = (ssrContext?: NuxtSSRContext) => {
    const cookies = universalCookies(ssrContext)
    const accessToken = cookies.get('access_token')
    const refreshToken = cookies.get('refresh_token')

    return {
        accessToken,
        refreshToken,
        decodedAccessToken: jwtDecode(accessToken),
        decodedRefreshToken: jwtDecode(refreshToken),
    }
}

export const writeAccessToken = (
    accessToken: string,
    ssrContext?: NuxtSSRContext,
) => {
    const cookies = universalCookies(ssrContext)
    cookies.set('access_token', accessToken, { path: '/' })
}

export const writeRefreshToken = (
    refreshToken: string,
    ssrContext?: NuxtSSRContext,
) => {
    const cookies = universalCookies(ssrContext)
    const decodedRefreshToken = jwtDecode(refreshToken)
    if (!decodedRefreshToken) {
        return
    }
    cookies.set('refresh_token', refreshToken, {
        path: '/',
        expires: new Date(decodedRefreshToken.exp * 1000),
    })
}

export const removeAccessToken = (ssrContext?: NuxtSSRContext) => {
    const cookies = universalCookies(ssrContext)
    cookies.remove('access_token', { path: '/' })
}

export const removeRefreshToken = (ssrContext?: NuxtSSRContext) => {
    const cookies = universalCookies(ssrContext)
    cookies.remove('refresh_token', { path: '/' })
}
