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
            'w-2 h-2': size === 'xs',
            'w-4 h-4': size === 'sm',
            'w-6 h-6': size === 'md' || !size,
            'w-8 h-8': size === 'lg',
            'w-10 h-10': size === 'xl',
            'w-[1.2em] h-[1.2em]': size === 'fit',
            'w-auto h-full': size === 'height',
            'leading-none': true,
        }"
    >
        <path :d="icon" class="fill-current" />
    </svg>
</template>
