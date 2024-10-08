<script setup lang="ts" generic="T">
    import { mdiClose } from '@mdi/js'

    const props = defineProps<{
        label: string
        value: T
        deletable?: boolean
        size?: 'sm' | 'md' | 'lg'
        variant?: 'primary' | 'secondary' | 'ai' | 'error' | 'warning'
    }>()

    defineEmits<{
        delete: [value: T]
    }>()
</script>
<template>
    <div
        class="border"
        :class="{
            'px-1 text-sm': size === 'sm',
            'px-2 py-1.5': size === 'md' || !size,
            'px-3 py-2 text-lg': size === 'lg',
            'label-primary pane-primary box-primary':
                variant === 'primary' || !variant,
            'label-secondary pane-secondary box-secondary':
                variant === 'secondary',
            'label-ai pane-ai box-ai': variant === 'ai',
            'label-error pane-error box-error': variant === 'error',
            'label-warning pane-warning box-warning': variant === 'warning',
        }"
    >
        {{ label }}
        <span
            class="p-1 inline-block leading-0"
            @click="$emit('delete', props.value)"
        >
            <SvgIcon
                :icon="mdiClose"
                class="inline-block leading-0"
                :size="size"
            />
        </span>
    </div>
</template>
