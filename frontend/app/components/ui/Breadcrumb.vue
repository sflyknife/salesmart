<script setup lang="ts">
    defineProps<{
        menus: {
            title: string
            path: string
        }[]
        current: string
    }>()
</script>
<template>
    <div>
        <template v-for="menu in menus" :key="menu.path">
            <NuxtLink class="link-primary" :to="menu.path">{{
                menu.title
            }}</NuxtLink>
            /
        </template>
        <span class="text-primary">{{ current }}</span>
    </div>
</template>
