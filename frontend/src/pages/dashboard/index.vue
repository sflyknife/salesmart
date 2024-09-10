<script setup lang="ts">
    const userStore = useUserStore()
    const now = new Date()
    const greetings = computed(() => {
        const hour = now.getHours()
        if (hour < 12) return 'Good morning'
        if (hour < 18) return 'Good afternoon'
        return 'Good evening'
    })
</script>
<template>
    <div>
        <div class="text-2xl font-medium">
            {{ greetings }} {{ userStore.user!.firstName }}
        </div>
        <p>Welcome to the dashboard. You can perform various actions here.</p>
        <LazyCustomerNotifications />
    </div>
</template>
