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
        headerClass?: string
        itemRowClass?: string
        skeleton?: {
            cols: number
            rows: number
            rowClass?: string
        }
        totalPages?: number
        emptyText?: string
    }>()
    const currentPage = defineModel<number>('currentPage', {
        default: 1,
    })
</script>
<template>
    <div>
        <div class="grid border-b-2" :class="[rowClass, headerClass]">
            <slot name="header" />
        </div>
        <LayoutGridSkeleton
            v-if="skeleton && fetching"
            :rows="skeleton.rows"
            :cols="skeleton.cols"
            :row-class="[rowClass, skeleton.rowClass].join(' ')"
        />
        <template v-if="!fetching">
            <div
                v-for="item in items"
                :key="item.id"
                :class="[rowClass, itemRowClass ?? 'grid border-b']"
            >
                <slot :item="item" />
            </div>
        </template>
        <div v-if="!items?.length && !fetching" class="text-center mb-2 py-4">
            <slot name="empty">{{ emptyText ?? 'No items available' }}</slot>
        </div>
        <div class="flex-grow"></div>
        <div v-if="items?.length" class="flex justify-center w-full mt-32">
            <LayoutPagination
                v-model="currentPage"
                :total-pages="totalPages ?? 0"
            />
        </div>
    </div>
</template>
