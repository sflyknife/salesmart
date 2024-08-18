<script setup lang="ts">
    defineProps<{
        icon?: string
    }>()
</script>
<template>
    <h1 class="mb-8 text-3xl font-medium label-primary">
        <SvgIcon
            v-if="icon"
            size="fit"
            :icon="icon"
            class="inline-block mr-2"
        />
        <slot />
    </h1>
</template>
