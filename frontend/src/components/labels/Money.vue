<script setup lang="ts">
    defineProps<{ value?: number | null }>()
</script>
<template>
    <span v-if="value">{{ value ?? false ? formatCurrency(value) : '' }}</span>
</template>
