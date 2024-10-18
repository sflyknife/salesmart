<script setup lang="ts">
    defineProps<{
        value?: number | null
        variant?: 'primary' | 'secondary' | 'ai'
    }>()
</script>
<template>
    <span
        :class="{
            'label-primary': variant === 'primary',
            'label-secondary': variant === 'secondary',
            'label-ai': variant === 'ai',
        }"
        >{{ (value ?? false) !== false ? formatCurrency(value!) : '' }}</span
    >
</template>
