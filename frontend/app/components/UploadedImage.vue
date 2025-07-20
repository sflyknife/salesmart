<script setup lang="ts">
    import { mdiFileImageOutline } from '@mdi/js'

    defineProps<{
        src?: string
        color?: string
        alt?: string
        objectFit?: 'contain' | 'cover' | 'fill' | 'none' | 'scale-down'
        placeholderSize?: 'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'fit'
        raw?: boolean
        rounded?: boolean
    }>()

    const getAssetUrl = useGetAssetUrl()
</script>
<template>
    <picture>
        <img
            v-if="src"
            class="w-full h-full"
            :class="{
                'object-contain': objectFit === 'contain' || !objectFit,
                'object-cover': objectFit === 'cover',
                'object-fill': objectFit === 'fill',
                'object-none': objectFit === 'none',
                'object-scale-down': objectFit === 'scale-down',
                'rounded-lg': rounded,
            }"
            :src="raw ? src : getAssetUrl(src)"
        />
        <slot v-else name="placeholder">
            <SvgIcon
                class="mx-auto"
                :size="placeholderSize"
                :icon="mdiFileImageOutline"
            />
        </slot>
    </picture>
</template>
