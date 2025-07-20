<script setup lang="ts">
    defineProps<{
        icon?: string
        title?: string
    }>()
</script>
<template>
    <h1 class="mb-8 text-3xl font-medium label-primary">
        <span>
            <SvgIcon
                v-if="icon"
                size="fit"
                :icon="icon"
                class="inline-block mr-2 align-middle"
            />
            {{ title }}
        </span>
        <slot />
    </h1>
</template>
