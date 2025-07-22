import type { CookieRef, NuxtSSRContext } from '#app'

import { authExchange } from '@urql/exchange-auth'
import { RefreshTokenDocument } from '~~/graphql/mutations/refresh-token.hook'
import type {
    RefreshTokenMutation,
    RefreshTokenMutationVariables,
} from '~~/graphql/mutations/refresh-token.hook'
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
export const createAuthExchange = (
    accessTokenCookie: CookieRef<string | null | undefined>,
    refreshTokenCookie: CookieRef<string | null | undefined>,
    ssrContext?: NuxtSSRContext,
) => {
    return authExchange(async (utils) => {
        return {
            addAuthToOperation(operation) {
                const accessToken = accessTokenCookie.value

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
                const refreshToken = refreshTokenCookie.value
                accessTokenCookie.value = null
                if (!refreshToken) {
                    return
                }
                console.log('Refreshing access token')

                const results = await utils
                    .mutate<
                        RefreshTokenMutation,
                        RefreshTokenMutationVariables
                    >(RefreshTokenDocument, {
                        token: refreshToken,
                    })
                    .catch((e) => {
                        console.error('Error refreshing token')
                        return e
                    })

                if (results.data?.refreshToken) {
                    const { accessToken, refreshToken } =
                        results.data.refreshToken
                    writeRefreshToken(refreshToken, ssrContext)
                    accessTokenCookie.value = accessToken
                    console.log('Access token refreshed')
                } else if (results.extensions?.reason === 'INVALID_TOKEN') {
                    console.log('Result', results)
                    refreshTokenCookie.value = null
                }
            },
            willAuthError(operation) {
                const decodedAccessToken = jwtDecode(accessTokenCookie.value)
                const decodedRefreshToken = jwtDecode(refreshTokenCookie.value)
                const operationNames: string[] = []
                if (
                    operation.kind === 'mutation' &&
                    operation.query.definitions.some((def) => {
                        return (
                            def.kind === 'OperationDefinition' &&
                            def.selectionSet.selections.some((node) => {
                                if (node.kind === 'Field') {
                                    operationNames.push(node.name.value)
                                }
                                return (
                                    node.kind === 'Field' &&
                                    [
                                        'login',
                                        'register',
                                        'refreshToken',
                                    ].includes(node.name.value)
                                )
                            })
                        )
                    })
                ) {
                    console.log('Filtered operation', operationNames)
                    return false
                }
                if (
                    decodedAccessToken &&
                    decodedAccessToken.exp * 1000 > Date.now()
                ) {
                    return false
                }

                console.log(
                    'Access token not found or expired, checking refresh token',
                )

                if (
                    decodedRefreshToken &&
                    decodedRefreshToken.exp * 1000 > Date.now()
                ) {
                    return true
                } else {
                    refreshTokenCookie.value = null
                }
                return false
            },
            didAuthError(error) {
                const wasAuthError = error.graphQLErrors.some((err) => {
                    return err.extensions?.code === 'FORBIDDEN'
                })
                console.error('didAuthError', wasAuthError)
                return wasAuthError
            },
        }
    })
}
