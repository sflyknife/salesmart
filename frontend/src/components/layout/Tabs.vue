<script setup lang="ts" generic="T extends { title: string; value: string }">
    defineProps<{
        tabs: T[]
    }>()
    const activeTab = defineModel<string | T | null>('activeTab')
</script>
<template>
    <div>
        <div>
            <div v-for="tab in tabs" :key="tab.value">
                {{ tab.title }}
            </div>
        </div>
        <slot :active-tab="activeTab" />
    </div>
</template>
