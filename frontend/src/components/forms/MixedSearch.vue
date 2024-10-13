<script setup lang="ts">
    const tabs = [
        { title: 'Fast search', value: 'fast' },
        { title: 'AI search', value: 'ai' },
    ]
</script>
<template>
    <LayoutTabs :tabs="tabs">
        <template #default="{ activeTab }">
            <div v-if="activeTab === 'fast'">Fast</div>
            <div v-else-if="activeTab === 'ai'">AI</div>
        </template>
    </LayoutTabs>
</template>
