<script setup lang="ts">
    defineProps<{
        items: {
            id: number
            snapshot: {
                id: number | string
                product?: {
                    primaryImage?: {
                        id: string
                        path: string
                    } | null
                } | null
            }
        }[]
        imageClass?: string
    }>()
</script>
<template>
    <div
        class="grid aspect-[4/3] gap-1"
        :class="{
            'grid-cols-2': items.length > 1,
            'grid-rows-2': items.length > 2,
        }"
    >
        <UploadedImage
            v-for="(item, i) in items.slice(0, 4)"
            :key="item.id"
            :src="item.snapshot.product?.primaryImage?.path"
            class="block w-full h-full"
            :class="{
                'col-span-2': items.length === 3 && i === 2,
            }"
            rounded
            object-fit="cover"
        />
    </div>
</template>
