<script setup lang="ts">
    import { mdiLoading } from '@mdi/js'

    withDefaults(
        defineProps<{
            loading?: boolean
            variant?: 'primary' | 'secondary' | 'ai' | 'danger' | 'warning'
            size?: 'sm' | 'md' | 'lg'
            rounded?: boolean
            tooltip?: string
            tooltipPosition?: 'top' | 'right' | 'bottom' | 'left'
        }>(),
        {
            loading: false,
            variant: 'primary',
            size: 'md',
            rounded: true,
            tooltip: undefined,
            tooltipPosition: 'bottom',
        },
    )
</script>
<template>
    <button
        :class="{
            'button-primary': variant === 'primary' || !variant,
            'button-secondary': variant === 'secondary',
            'button-ai': variant === 'ai',
            'button-error': variant === 'danger',
            'button-warning': variant === 'warning',
            'px-4 py-2 text-base': size === 'md' || !size,
            'px-2 py-1 text-sm': size === 'sm',
            'px-6 py-3 text-lg': size === 'lg',
            relative: loading || 'tooltip',
            rounded,
        }"
        :disabled="loading"
    >
        <slot></slot>
        <div
            v-if="loading"
            class="absolute inset-0 flex items-center justify-center"
        >
            <SvgIcon :icon="mdiLoading" :size="size" class="animate-spin" />
        </div>
        <WidgetsTooltip
            v-if="tooltip"
            :position="tooltipPosition"
            :variant="variant"
        >
            {{ tooltip }}
        </WidgetsTooltip>
    </button>
</template>
