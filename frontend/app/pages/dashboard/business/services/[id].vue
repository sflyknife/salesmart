<script lang="ts" setup>
    import { useRoute } from 'vue-router'

    const route = useRoute()
    const serviceId = route.params.id
</script>
<template>
    <div>
        <h1>Service Details</h1>
        <p>Service ID: {{ serviceId }}</p>
    </div>
</template>
