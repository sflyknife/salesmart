<script setup lang="ts">
    import { mdiCheckCircle, mdiLoading } from '@mdi/js'

    const props = defineProps<{
        size?: 'sm' | 'md' | 'lg'
        variant?: 'primary' | 'secondary' | 'ai' | 'error'
        disabled?: boolean
        rounded?: boolean
        loading?: boolean
        circle?: boolean
        iconOff?: string
        iconOn?: string
    }>()
    const enabled = defineModel<boolean>()
    const toggle = () => {
        if (props.disabled) return
        enabled.value = !enabled.value
    }
</script>
<template>
    <div
        class="inline-block align-middle ring-1 transition-colors p-[1px] group"
        :class="{
            'w-12 h-6': size === 'sm',
            'w-16 h-8': size === 'md' || !size,
            'w-20 h-10': size === 'lg',
            'cursor-pointer': !disabled,
            'opacity-50 cursor-not-allowed': disabled,
            'bg-primary-200 dark:bg-primary-600/50':
                enabled && (!variant || variant === 'primary'),
            'bg-secondary-200 dark:bg-secondary-600/50':
                enabled && variant === 'secondary',
            'bg-ai-200 dark:bg-ai-600/50': enabled && variant === 'ai',
            'bg-red-200 dark:bg-red-600/50': enabled && variant === 'error',
            'ring-primary-100 dark:ring-primary-600':
                !variant || variant === 'primary',
            'ring-secondary-100 dark:ring-secondary-600':
                variant === 'secondary',
            'ring-ai-100 dark:ring-ai-600': variant === 'ai',
            'ring-red-100 dark:ring-red-600': variant === 'error',
            rounded,
            'rounded-full': circle,
        }"
        @click="toggle"
    >
        <div
            class="aspect-square h-full transition-all inline-flex items-center justify-center border"
            :class="{
                'bg-primary-50 dark:bg-primary-500 border-primary-500 text-primary-500 dark:text-primary-200':
                    !variant || variant === 'primary',

                'bg-secondary-50 dark:bg-secondary-500 border-secondary-500 text-secondary-500 dark:text-secondary-200':
                    variant === 'secondary',
                'bg-ai-50 dark:bg-ai-500 border-ai-500 text-ai-500 dark:text-ai-200':
                    variant === 'ai',
                'bg-red-50 dark:bg-red-500 border-red-500 text-red-500 dark:text-red-200':
                    variant === 'error',
                'translate-x-0': !enabled,
                'translate-x-full ml-[2px]': enabled,
                rounded,
                'rounded-full': circle,
            }"
        >
            <SvgIcon
                :icon="
                    loading
                        ? mdiLoading
                        : (enabled ? iconOn : iconOff) || mdiCheckCircle
                "
                class="transition-opacity"
                :class="{
                    'opacity-0': !enabled && !loading && !iconOff,
                    'opacity-100': enabled || loading || iconOff,
                    'animate-spin': loading,
                }"
            />
        </div>
        <WidgetsTooltip position="bottom" :variant="variant">
            {{ enabled ? 'Enabled' : 'Disabled' }}
        </WidgetsTooltip>
    </div>
</template>
