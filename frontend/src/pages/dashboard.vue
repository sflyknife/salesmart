<script lang="ts" setup>
    const userStore = useUserStore()
    definePageMeta({
        middleware: ['auth'],
    })
</script>
<template>
    <div v-if="userStore.user" class="h-full pane">
        <div class="flex flex-col h-full container mx-auto">
            <div>
                Hello {{ userStore.user.firstName }}
                {{ userStore.user.lastName }}
            </div>
            <div class="flex flex-grow">
                <div class="w-96 h-full"></div>
                <div class="flex-grow h-full">
                    <router-view />
                </div>
            </div>
        </div>
    </div>
</template>
