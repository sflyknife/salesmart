<script setup lang="ts">
    defineProps<{
        loading?: boolean
    }>()
</script>
<template>
    <button
        class="bg-blue-500 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded"
        :disabled="loading"
    >
        <slot></slot>
    </button>
</template>
