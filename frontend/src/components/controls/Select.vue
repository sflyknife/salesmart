<script setup lang="ts">
    defineProps<{
        size?: 'sm' | 'md' | 'lg'
        variant?: 'primary' | 'secondary'
        error?: string | boolean
        borderless?: boolean
    }>()
    const value = defineModel<string | null>()
</script>
<template>
    <select
        v-model="value"
        :class="{
            border: !borderless,
            'p-1': size === 'sm',
            'p-2': size === 'md' || !size,
            'p-3': size === 'lg',
            'input-error': error,
            'input-primary': (variant === 'primary' || !variant) && !error,
            'input-secondary': variant === 'secondary' && !error,
        }"
    >
        <slot />
    </select>
</template>
