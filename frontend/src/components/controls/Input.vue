<script setup lang="ts">
    const props = defineProps<{
        error?: string | boolean
        variant?: 'primary' | 'secondary' | 'ai'
        value?: string
        size?: 'sm' | 'md' | 'lg'
        borderless?: boolean
    }>()
    const modelValue = defineModel<string | number | null | undefined>()

    if (props.value) {
        modelValue.value = props.value
    }
</script>
<template>
    <input
        v-model="modelValue"
        :class="{
            border: !borderless,
            'p-1': size === 'sm',
            'p-2': size === 'md' || !size,
            'p-3': size === 'lg',
            'input-error': error,
            'input-primary': (variant === 'primary' || !variant) && !error,
            'input-secondary': variant === 'secondary' && !error,
            'input-ai': variant === 'ai' && !error,
        }"
    />
</template>
