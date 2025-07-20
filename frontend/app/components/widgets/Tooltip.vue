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
        alignment?: 'start' | 'center' | 'end'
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
            'top-full translate-y-2': position === 'bottom',
            'bottom-full -translate-y-2': position === 'top',
            '-translate-x-1/2':
                (alignment === 'center' || !alignment) &&
                (position === 'top' || position === 'bottom'),
            'left-0':
                alignment === 'start' &&
                (position === 'top' || position === 'bottom'),
            'right-0':
                alignment === 'end' &&
                (position === 'top' || position === 'bottom'),
        }"
    >
        <slot />
    </div>
</template>
