<script setup lang="ts">
    import { mdiDotsHorizontal } from '@mdi/js'
    import { computed } from 'vue'
    const props = defineProps<{
        totalPages: number
        maxVisible?: number
    }>()

    const currentPage = defineModel<number>({
        default: 1,
    })

    const items = computed(() => {
        return generatePagination(
            currentPage.value,
            props.totalPages,
            props.maxVisible ?? 5,
        )
    })
</script>
<template>
    <div class="grid grid-flow-col gap-x-4 items-center">
        <template v-for="(item, i) in items" :key="`page-${i}`">
            <ButtonsBase
                v-if="item !== null"
                :variant="item === currentPage ? 'primary' : 'secondary'"
                @click="currentPage = item"
            >
                {{ item }}
            </ButtonsBase>
            <SvgIcon v-else :icon="mdiDotsHorizontal" class="label-secondary" />
        </template>
    </div>
</template>
