<script setup lang="ts">
    import { mdiLoading } from '@mdi/js'

    withDefaults(
        defineProps<{
            loading?: boolean
            variant?: 'primary' | 'secondary' | 'ai' | 'error' | 'warning'
            size?: 'sm' | 'md' | 'lg'
            icon: string
            rounded?: boolean
            tooltip?: string
            tooltipPosition?: 'top' | 'right' | 'bottom' | 'left'
            tooltipAlignment?: 'start' | 'center' | 'end'
        }>(),
        {
            loading: false,
            variant: 'primary',
            size: 'md',
            rounded: true,
            tooltip: undefined,
            tooltipPosition: 'bottom',
            tooltipAlignment: 'center',
        },
    )
</script>
<template>
    <button
        class="group"
        :class="{
            'button-primary': variant === 'primary' || !variant,
            'button-secondary': variant === 'secondary',
            'button-ai': variant === 'ai',
            'button-error': variant === 'error',
            'button-warning': variant === 'warning',
            'p-2': size === 'md' || !size,
            'p-1.5': size === 'sm',
            'p-3': size === 'lg',
            relative: loading || tooltip,
            rounded,
        }"
        :disabled="loading"
    >
        <SvgIcon
            :size="size"
            :icon="loading ? mdiLoading : icon"
            :class="{
                'animate-spin': loading,
            }"
        />
        <WidgetsTooltip
            v-if="tooltip"
            :position="tooltipPosition"
            :variant="variant"
            :alignment="tooltipAlignment"
        >
            {{ tooltip }}
        </WidgetsTooltip>
    </button>
</template>
