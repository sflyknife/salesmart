import type { NuxtSSRContext } from '#app'

import { authExchange } from '@urql/exchange-auth'
import { jwtDecode } from './jwtDecode'
import {
    RefreshTokenDocument,
    type RefreshTokenMutation,
    type RefreshTokenMutationVariables,
} from '~~/graphql/mutations/refreshToken.hook'
import Cookies from 'universal-cookie'
import type { Operation } from '@urql/vue'

const appendOperation = (operation: Operation): Operation => {
    const operationName = operation.query.definitions
        // eslint-disable-next-line @typescript-eslint/no-explicit-any
        .map((def: any) => def.name?.value)
        .join(',')
    if (!operationName) return operation

    const url = new URL(operation.context.url)
    url.searchParams.append('operation', operationName)
    return {
        ...operation,
        context: {
            ...operation.context,
            url: url.toString(),
        },
    }
}
export const createAuthExchange = (ssrContext?: NuxtSSRContext) => {
    return authExchange(async (utils) => {
        const ssrEvent = ssrContext?.event
        const cookies = new Cookies(ssrEvent?.node.req.headers.cookie)

        await Promise.resolve(null)
        return {
            addAuthToOperation(operation) {
                const accessToken = cookies.get('access_token')

                if (process.env.NODE_ENV === 'development') {
                    operation = appendOperation(operation)
                }
                if (!accessToken) {
                    return operation
                }
                return utils.appendHeaders(operation, {
                    Authorization: `Bearer ${accessToken}`,
                })
            },
            async refreshAuth() {
                const refreshToken = cookies.get('refresh_token')

                if (ssrEvent) {
                    deleteCookie(ssrEvent, 'access_token')
                } else {
                    cookies.remove('access_token', { path: '/' })
                }

                if (!refreshToken) {
                    return
                }
                console.log('freshing token')

                const results = await utils.mutate<
                    RefreshTokenMutation,
                    RefreshTokenMutationVariables
                >(RefreshTokenDocument, {
                    token: refreshToken,
                })

                console.log('token refreshed')

                if (ssrEvent) {
                    deleteCookie(ssrEvent, 'refresh_token')
                } else {
                    cookies.remove('refresh_token', { path: '/' })
                }

                if (results.data?.refreshToken) {
                    const { accessToken, refreshToken } =
                        results.data.refreshToken
                    // cookies.set('access_token', accessToken, { path: '/' })
                    setCookie(ssrEvent!, 'access_token', accessToken, {
                        path: '/',
                    })
                    const decodedRefreshToken = jwtDecode(refreshToken)
                    if (decodedRefreshToken) {
                        if (ssrEvent) {
                            setCookie(ssrEvent, 'refresh_token', refreshToken, {
                                path: '/',
                                expires: new Date(
                                    decodedRefreshToken.exp * 1000,
                                ),
                            })
                        } else {
                            cookies.set('refresh_token', refreshToken, {
                                path: '/',
                                expires: new Date(
                                    decodedRefreshToken.exp * 1000,
                                ),
                            })
                        }
                    }
                }
            },
            willAuthError(operation) {
                const accessToken = cookies.get('access_token')
                const refreshToken = cookies.get('refresh_token')

                const decodedToken = accessToken ? jwtDecode(accessToken) : null
                if (
                    operation.kind === 'mutation' &&
                    operation.query.definitions.some((def) => {
                        return (
                            def.kind === 'OperationDefinition' &&
                            def.selectionSet.selections.some((node) => {
                                return (
                                    node.kind === 'Field' &&
                                    (node.name.value === 'login' ||
                                        node.name.value === 'register' ||
                                        node.name.value === 'refreshToken')
                                )
                            })
                        )
                    })
                ) {
                    return false
                }
                if (decodedToken && decodedToken.exp * 1000 > Date.now()) {
                    return false
                }

                console.log('willAuthError', decodedToken, operation)

                if (!accessToken && refreshToken) {
                    console.log('no access token, but refresh token exists')
                    const decodedRefreshToken = jwtDecode(refreshToken)
                    if (
                        !decodedRefreshToken ||
                        decodedRefreshToken.exp * 1000 > Date.now()
                    ) {
                        console.log('refresh token valid')
                        return true
                    } else {
                        cookies.remove('refresh_token', { path: '/' })
                    }
                }
                return false
            },
            didAuthError(error) {
                console.error('didAuthError', error)
                return error.graphQLErrors.some((err) => {
                    return err.extensions?.code === 'FORBIDDEN'
                })
            },
        }
    })
}
