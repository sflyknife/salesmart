<script lang="ts" setup>
    const userStore = useUserStore()
    definePageMeta({
        middleware: ['auth'],
    })

    const isCustomer = computed(() => userStore.user?.role?.key === 'customer')
    const canAdmin = computed(() =>
        ['admin', 'staff'].includes(userStore.user?.role?.key ?? ''),
    )
</script>
<template>
    <ClientOnly>
        <div v-if="userStore.user" class="h-full pane pt-12">
            <div class="flex flex-grow container h-full mx-auto pb-32">
                <div class="w-96 h-full mr-8">
                    <LazyCustomerDashboardMenu v-if="isCustomer" />
                    <LazyAdminDashboardMenu v-if="canAdmin" />
                </div>
                <div class="flex-grow h-full">
                    <router-view />
                </div>
            </div>
        </div>
    </ClientOnly>
</template>
