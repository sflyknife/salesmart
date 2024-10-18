<script setup lang="ts">
    import { mdiClose } from '@mdi/js'
    defineProps<{
        size?: 'sm' | 'md' | 'lg'
    }>()
</script>
<template>
    <SvgIcon class="cursor-pointer" :size="size" :icon="mdiClose" />
</template>
