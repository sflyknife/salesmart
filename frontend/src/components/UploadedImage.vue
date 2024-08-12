<script setup lang="ts">
    const props = defineProps<{
        src: string
    }>()

    const url = useAssetUrl(computed(() => props.src))
</script>
<template>
    <img :src="url" />
</template>
