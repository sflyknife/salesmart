<script setup lang="ts">
    import { mdiFileImageOutline } from '@mdi/js'

    const props = defineProps<{
        src?: string
        color?: string
    }>()

    const getAssetUrl = useGetAssetUrl()

    const imageSrc = computed(() => {
        // base64 svg string as default
        const svg = encodeBase64(
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="${props.color || '#888D94'}"><path d="${mdiFileImageOutline}" /></svg>`,
        )
        return props.src
            ? getAssetUrl.value(props.src)
            : 'data:image/svg+xml;base64,' + svg
    })
</script>
<template>
    <img :src="imageSrc" />
</template>
