<script setup lang="ts">
    defineProps<{
        value?: number | null
        variant?: 'primary' | 'secondary' | 'ai' | 'warning'
    }>()
</script>
<template>
    <span
        :class="{
            'label-primary': variant === 'primary',
            'label-secondary': variant === 'secondary',
            'label-ai': variant === 'ai',
            'text-orange-500': variant === 'warning',
        }"
        >{{ (value ?? false) !== false ? formatCurrency(value!) : '' }}</span
    >
</template>
