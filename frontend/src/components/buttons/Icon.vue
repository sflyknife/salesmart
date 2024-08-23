<script setup lang="ts">
    import { mdiLoading } from '@mdi/js'

    withDefaults(
        defineProps<{
            loading?: boolean
            variant?: 'primary' | 'secondary' | 'ai' | 'error' | 'warning'
            size?: 'sm' | 'md' | 'lg'
            icon: string
            rounded?: boolean
        }>(),
        {
            loading: false,
            variant: 'primary',
            size: 'md',
            rounded: true,
        },
    )
</script>
<template>
    <button
        :class="{
            'button-primary': variant === 'primary' || !variant,
            'button-secondary': variant === 'secondary',
            'button-ai': variant === 'ai',
            'button-error': variant === 'error',
            'button-warning': variant === 'warning',
            'p-2': size === 'md' || !size,
            'p-1.5': size === 'sm',
            'p-3': size === 'lg',
            rounded,
        }"
        :disabled="loading"
    >
        <SvgIcon
            :size="size"
            :icon="loading ? mdiLoading : icon"
            :class="loading ? 'animate-spin' : ''"
        />
    </button>
</template>
