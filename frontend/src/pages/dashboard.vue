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
            <div
                class="grid grid-cols-7 flex-grow container h-full mx-auto pb-32 gap-8"
            >
                <div class="h-full col-span-2">
                    <LazyCustomerDashboardMenu v-if="isCustomer" />
                    <LazyAdminDashboardMenu v-if="canAdmin" />
                </div>
                <div class="col-span-5 h-full">
                    <router-view />
                </div>
            </div>
        </div>
    </ClientOnly>
</template>
