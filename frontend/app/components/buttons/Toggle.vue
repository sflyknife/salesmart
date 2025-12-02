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
        name?: string
        value?: string | number
    }>()
    const enabled = defineModel<boolean>()
    const toggle = () => {
        if (props.disabled) return
        enabled.value = !enabled.value
        console.log('toggle??')
    }
</script>
<template>
    <div
        class="group m-[1px] inline-block p-[1px] align-middle ring-1 transition-colors"
        :class="{
            'h-6 w-12': size === 'sm',
            'h-8 w-16': size === 'md' || !size,
            'h-10 w-20': size === 'lg',
            'cursor-pointer': !disabled,
            'cursor-not-allowed opacity-50': disabled,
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
        @click.prevent.stop="toggle"
    >
        <div class="relative h-full w-full overflow-hidden">
            <div
                class="absolute inline-flex aspect-square h-full items-center justify-center border transition-all"
                :class="{
                    'border-primary-500 bg-primary-50 text-primary-500 dark:bg-primary-500 dark:text-primary-200':
                        !variant || variant === 'primary',

                    'border-secondary-500 bg-secondary-50 text-secondary-500 dark:bg-secondary-500 dark:text-secondary-200':
                        variant === 'secondary',
                    'border-ai-500 bg-ai-50 text-ai-500 dark:bg-ai-500 dark:text-ai-200':
                        variant === 'ai',
                    'border-red-500 bg-red-50 text-red-500 dark:bg-red-500 dark:text-red-200':
                        variant === 'error',
                    'left-0 translate-x-0': !enabled,
                    'left-full -translate-x-full': enabled,
                    rounded,
                    'rounded-full': circle,
                }"
            >
                <SvgIcon
                    size="height"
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
        </div>
        <WidgetsTooltip position="bottom" :variant="variant">
            {{ enabled ? 'Enabled' : 'Disabled' }}
        </WidgetsTooltip>
        <input
            type="checkbox"
            class="hidden"
            :checked="enabled"
            :name="name"
            :value="String(value)"
        />
    </div>
</template>
