<script setup lang="ts">
    defineProps<{
        loading?: boolean
        variant?: 'primary' | 'secondary' | 'ai'
        size?: 'sm' | 'md' | 'lg'
    }>()
</script>
<template>
    <button
        :class="{
            'button-primary': variant === 'primary' || !variant,
            'button-secondary': variant === 'secondary',
            'button-ai': variant === 'ai',
            'px-4 py-2': size === 'md' || !size,
            'px-2 py-1': size === 'sm',
            'px-6 py-3': size === 'lg',
            rounded: true,
        }"
        :disabled="loading"
    >
        <slot></slot>
    </button>
</template>
