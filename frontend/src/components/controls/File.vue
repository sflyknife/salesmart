<script setup lang="ts">
    const props = defineProps<{
        error?: string | boolean
        variant?: 'primary' | 'secondary' | 'ai'
        value?: string
        size?: 'sm' | 'md' | 'lg'
        fileType?: 'image' | 'generic' | 'pdf'
    }>()

    const accept = computed(() => {
        if (props.fileType === 'image') {
            return 'image/*'
        } else if (props.fileType === 'pdf') {
            return 'application/pdf'
        } else {
            return ''
        }
    })
</script>
<template>
    <input
        type="file"
        :class="{
            'p-1': size === 'sm',
            'p-1.5': size === 'md' || !size,
            'p-2': size === 'lg',
            'input-primary': (variant === 'primary' || !variant) && !error,
            'input-secondary': variant === 'secondary' && !error,
            'input-ai': variant === 'ai' && !error,
            'input-error': error,
            'file-primary': variant === 'primary' || !variant,
            'file-secondary': variant === 'secondary',
            'file-ai': variant === 'ai',
        }"
        :accept="accept"
    />
</template>
