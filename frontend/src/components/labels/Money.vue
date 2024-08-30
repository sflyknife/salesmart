<script setup lang="ts">
    defineProps<{ value?: number | null }>()
</script>
<template>
    <span>{{ (value ?? false) !== false ? formatCurrency(value!) : '' }}</span>
</template>
