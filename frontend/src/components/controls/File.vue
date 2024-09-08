<script setup lang="ts">
    const props = defineProps<{
        error?: string | boolean
        variant?: 'primary' | 'secondary' | 'ai'
        value?: string
        size?: 'sm' | 'md' | 'lg'
        fileType?: 'image' | 'generic' | 'pdf'
        borderless?: boolean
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
        class="block file:h-full"
        :class="{
            border: !borderless,
            'input-primary': (variant === 'primary' || !variant) && !error,
            'file:px-4 file:py-1 file:text-base': size === 'md' || !size,
            'file:px-2 file:text-sm text-sm': size === 'sm',
            'file:px-6 file:py-2 file:text-lg tex-lg': size === 'lg',
            'file-primary': variant === 'primary' || !variant,
            'file-secondary': variant === 'secondary',
            'file-ai': variant === 'ai',
        }"
        :accept="accept"
    />
</template>
