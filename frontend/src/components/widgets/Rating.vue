<script setup lang="ts">
    import { mdiStar } from '@mdi/js'

    defineProps<{
        rating: number
    }>()
</script>
<template>
    <div class="grid grid-cols-5 gap-x-1 w-fit">
        <SvgIcon
            v-for="i in 5"
            :key="'star-' + i"
            :icon="mdiStar"
            :class="{
                'text-yellow-500': i <= rating,
                'text-gray-300': i > rating,
            }"
        />
    </div>
</template>
