<script setup lang="ts">
    const emit = defineEmits<{
        mounted: []
    }>()

    onMounted(() => {
        emit('mounted')
    })
</script>
<template>
    <slot />
</template>
