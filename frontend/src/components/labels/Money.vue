<script setup lang="ts">
    defineProps<{ value: number }>()
</script>
<template>
    <span v-if="value">{{ formatCurrency(value) }}</span>
</template>
