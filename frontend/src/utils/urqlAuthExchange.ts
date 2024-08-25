import type { NuxtSSRContext } from '#app'

import { authExchange } from '@urql/exchange-auth'
import {
    RefreshTokenDocument,
    type RefreshTokenMutation,
    type RefreshTokenMutationVariables,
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
export const createAuthExchange = (ssrContext?: NuxtSSRContext) => {
    return authExchange(async (utils) => {
        await Promise.resolve(null)
        return {
            addAuthToOperation(operation) {
                const accessToken = readTokens(ssrContext).accessToken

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
                const refreshToken = readTokens(ssrContext).refreshToken
                removeAccessToken()

                if (!refreshToken) {
                    return
                }
                console.log('freshing token')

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

                console.log('token refreshed')

                if (results.data?.refreshToken) {
                    const { accessToken, refreshToken } =
                        results.data.refreshToken
                    // cookies.set('access_token', accessToken, { path: '/' })
                    writeAccessToken(accessToken, ssrContext)
                    writeRefreshToken(refreshToken, ssrContext)
                } else if (results.extensions?.reason === 'INVALID_TOKEN') {
                    console.log('Result', results)
                    removeRefreshToken()
                }
            },
            willAuthError(operation) {
                const { decodedAccessToken, decodedRefreshToken } =
                    readTokens(ssrContext)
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

                console.log('Check refresh token')

                if (
                    decodedRefreshToken &&
                    decodedRefreshToken.exp * 1000 > Date.now()
                ) {
                    console.log('refresh token valid')
                    return true
                } else {
                    console.log('Refresh token expired')
                    removeRefreshToken()
                }
                console.log('No token')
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
