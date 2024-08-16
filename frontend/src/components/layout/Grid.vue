<script
    setup
    lang="ts"
    generic="
        T extends {
            id: number | string
        }
    "
>
    defineProps<{
        items?: T[]
        rowClass?: string
        fetching?: boolean
        skeleton?: {
            cols: number
            rows: number
        }
        totalPages?: number
    }>()
    const currentPage = defineModel<number>('currentPage', {
        default: 1,
    })
</script>
<template>
    <div class="grid" :class="rowClass">
        <slot name="header" />
    </div>
    <LayoutGridSkeleton
        v-if="fetching && skeleton"
        :rows="skeleton.rows"
        :cols="skeleton.cols"
        :row-class="rowClass"
    />
    <div v-for="item in items" :key="item.id" class="grid" :class="rowClass">
        <slot :item="item" />
    </div>
    <div v-if="items?.length && !fetching" class="text-center mb-2 py-4">
        <slot name="empty"> No items available. </slot>
    </div>
    <div class="flex-grow"></div>
    <div v-if="items?.length" class="flex justify-center w-full">
        <LayoutPagination
            v-model="currentPage"
            :total-pages="totalPages ?? 0"
        />
    </div>
</template>
