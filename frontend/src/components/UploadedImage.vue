<script setup lang="ts">
    import { mdiFileImageOutline } from '@mdi/js'

    defineProps<{
        src?: string
        color?: string
        alt?: string
        objectFit?: 'contain' | 'cover' | 'fill' | 'none' | 'scale-down'
        placeholderSize?: 'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'fit'
    }>()

    const getAssetUrl = useGetAssetUrl()
</script>
<template>
    <picture>
        <img v-if="src" class="w-full h-full" :src="getAssetUrl(src)" />
        <SvgIcon
            v-else
            class="mx-auto"
            :size="placeholderSize"
            :icon="mdiFileImageOutline"
        />
    </picture>
</template>
