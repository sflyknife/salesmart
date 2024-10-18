<script lang="ts" setup>
    defineProps<{
        variant?:
            | 'primary'
            | 'secondary'
            | 'ai'
            | 'error'
            | 'warning'
            | 'danger'
        position?: 'top' | 'right' | 'bottom' | 'left'
    }>()
</script>
<template>
    <div
        class="absolute border px-2 py-1 opacity-0 group-hover:opacity-100 invisible group-hover:visible rounded transition-all text-xs z-10 pointer-events-none text-nowrap shadow-lg"
        :class="{
            'pane-primary box-primary': variant === 'primary' || !variant,
            'pane-secondary box-secondary': variant === 'secondary',
            'pane-ai box-ai': variant === 'ai',
            'pane-error box-error': variant === 'error' || variant === 'danger',
            'pane-warning box-warning': variant === 'warning',
            'left-full top-1/2 translate-x-2 -translate-y-1/2':
                position === 'right' || !position,
            'right-full top-1/2 -translate-x-2 -translate-y-1/2':
                position === 'left',
            'top-full left-1/2 -translate-x-1/2 translate-y-2':
                position === 'bottom',
            'bottom-full left-1/2 -translate-x-1/2 -translate-y-2':
                position === 'top',
        }"
    >
        <slot />
    </div>
</template>
