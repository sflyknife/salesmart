<script setup lang="ts">
    const route = useRoute()
    const clientId = computed(() => route.params.id as string)
</script>
<template>
    <div>Client details {{ clientId }}</div>
</template>
