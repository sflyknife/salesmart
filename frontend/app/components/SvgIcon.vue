<script setup lang="ts">
    defineProps<{
        icon: string
        size?: 'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'fit' | 'height'
    }>()
</script>
<template>
    <svg
        viewBox="0 0 24 24"
        :class="{
            'h-2 w-2': size === 'xs',
            'h-4 w-4': size === 'sm',
            'h-6 w-6': size === 'md' || !size,
            'h-8 w-8': size === 'lg',
            'h-10 w-10': size === 'xl',
            'h-[1.2em] w-[1.2em]': size === 'fit',
            'h-full w-auto': size === 'height',
            'leading-none': true,
        }"
    >
        <path :d="icon" class="fill-current" />
    </svg>
</template>
