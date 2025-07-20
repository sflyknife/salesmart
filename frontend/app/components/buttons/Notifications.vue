<script setup lang="ts">
    import { mdiBell } from '@mdi/js'
    import { useAlertsQuery } from '~~/graphql/queries/alerts.hook'
    const userStore = useUserStore()

    const { data, executeQuery } = useAlertsQuery({
        variables: {},
        requestPolicy: 'cache-and-network',
        pause: !userStore.user,
    })

    const { pause, resume } = useIntervalFn(() => {
        if (userStore.user) {
            executeQuery()
        }
    }, 30 * 1000)

    watch(
        () => userStore.user,
        () => {
            if (userStore.user) {
                resume()
            } else {
                pause()
            }
        },
        { immediate: true },
    )
</script>
<template>
    <ClientOnly>
        <NuxtLink to="/dashboard" class="link-primary block relative group">
            <SvgIcon class="inline-block" :icon="mdiBell" />
            <span
                v-if="data?.me.unreadNotificationCount"
                class="flex text-xs w-5 h-5 items-center justify-center absolute right-0 top-0 pane-error rounded-full translate-x-1/2 -translate-y-1/2 leading-none"
            >
                {{ data?.me.unreadNotificationCount }}
            </span>
            <WidgetsTooltip position="bottom">
                Notifications
                {{
                    data?.me.unreadNotificationCount
                        ? `(${data?.me.unreadNotificationCount})`
                        : ''
                }}</WidgetsTooltip
            >
        </NuxtLink>
    </ClientOnly>
</template>
