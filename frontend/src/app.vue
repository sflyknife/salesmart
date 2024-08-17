<script setup lang="ts">
    import { useRefreshTokenMutation } from '~~/graphql/mutations/refresh-token.hook'

    const { ssrContext } = useNuxtApp()
    const { decodedAccessToken, decodedRefreshToken, refreshToken } =
        readTokens(ssrContext)
    const { executeMutation } = useRefreshTokenMutation()

    const userStore = useUserStore()
    if (
        (!decodedAccessToken || decodedAccessToken.exp < Date.now() / 1000) &&
        decodedRefreshToken &&
        decodedRefreshToken.exp > Date.now() / 1000
    ) {
        console.log('Refreshing token...')
        try {
            const resp = await executeMutation({ token: refreshToken! })
            if (resp.data) {
                const { accessToken, refreshToken, user } =
                    resp.data.refreshToken
                writeAccessToken(accessToken, ssrContext)
                writeRefreshToken(refreshToken, ssrContext)
                userStore.setUser(user)
            }
        } catch (e) {
            console.error('Failed to refresh token:', e)
        }
    } else if (
        decodedAccessToken &&
        decodedAccessToken.exp > Date.now() / 1000
    ) {
        try {
            await userStore.refreshUser()
        } catch (e) {
            console.error('Failed to refresh user:', e)
        }
    }
</script>
<template>
    <div class="w-dvw h-dvh flex flex-col overflow-x-hidden overflow-y-auto">
        <LayoutTopNav />
        <div class="grow">
            <NuxtPage />
        </div>
        <LayoutFooter />
    </div>
</template>
