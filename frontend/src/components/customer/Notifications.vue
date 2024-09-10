<script setup lang="ts">
    import { mdiClose } from '@mdi/js'
    import { useNotificationReadMutation } from '~~/graphql/mutations/notification-read.hook'
    import { useNotificationsQuery } from '~~/graphql/queries/notifications.hook'

    const { data: notifications } = useNotificationsQuery({
        variables: {
            page: 1,
            first: 12,
        },
        requestPolicy: 'cache-and-network',
    })
    const { executeMutation } = useNotificationReadMutation()

    const unreads = computed(() => {
        return notifications.value?.notifications.data.filter(
            (notification) => !notification.readAt,
        )
    })
</script>
<template>
    <div class="pt-8">
        <h2 class="text-xl font-semibold label-primary mb-4">What's new?</h2>
        <div v-if="unreads?.length === 0" class="text-center mt-4">
            It's quiet here but we have new products on shelves.
            <NuxtLink to="/products" class="link-primary">them out!</NuxtLink>
        </div>
        <div v-else>
            <div
                v-for="notification in unreads"
                :key="notification.id"
                class="relative group"
            >
                <div
                    class="[&_a]:text-primary-500 [&_a]:dark:text-primary-400 [&_a]:hover:underline pane-secondary p-2 mb-2 rounded"
                    v-html="notification.content"
                />
                <SvgIcon
                    class="absolute right-2 top-2 opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity"
                    :icon="mdiClose"
                    @click="executeMutation({ id: notification.id })"
                />
            </div>
        </div>
    </div>
</template>
