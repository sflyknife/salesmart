<script setup lang="ts">
    import { useRefreshTokenMutation } from '~~/graphql/mutations/refresh-token.hook'

    const { ssrContext } = useNuxtApp()
    const { decodedAccessToken, decodedRefreshToken, refreshToken } =
        readTokens(ssrContext)
    const { executeMutation } = useRefreshTokenMutation()

    const userStore = useUserStore()
    const confirmationStore = useConfirmationStore()
    const appName = 'Sale Smart'
    useHead({
        titleTemplate(title) {
            return title ? `${title} - ${appName}` : appName
        },
    })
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
            console.error('Failed to refresh user:')
        }
    }
</script>
<template>
    <div class="min-h-dvh flex flex-col">
        <LayoutTopNav class="sticky top-0 z-10" />
        <div class="grow relative">
            <NuxtPage />
        </div>
        <LayoutFooter />
        <ClientOnly>
            <OverlaysToaster />
            <Teleport to="#teleports">
                <OverlaysConfirmationDialog
                    v-model="confirmationStore.open"
                    :title="
                        confirmationStore.confirmation?.title ??
                        'Please confirm'
                    "
                    :message="confirmationStore.confirmation?.content"
                    :button-text="
                        confirmationStore.confirmation?.actionText ?? 'Confirm'
                    "
                    :busy="confirmationStore.busy"
                    :button-variant="confirmationStore.confirmation?.variant"
                    @action="
                        confirmationStore.confirmation?.callback?.(
                            confirmationStore.close,
                        )
                    "
                />
            </Teleport>
        </ClientOnly>
    </div>
</template>
