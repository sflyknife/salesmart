<script setup lang="ts">
    import { mdiTagText } from '@mdi/js'
    import { useTaxCodesQuery } from '~~/graphql/queries/tax-codes.hook'

    const page = useRoutePaginator()
    useDashboardMeta({ icon: String(mdiTagText) })

    const { data, fetching, error } = useTaxCodesQuery()
    const rowClass = 'grid grid-cols-[1fr,1fr,2fr,1fr] gap-4 py-2 items-center'
</script>
<template>
    <div>
        <LayoutGrid
            :items="data?.taxCodes?.data"
            :fetching="fetching"
            :row-class="rowClass"
            :empty-text="
                error ? 'Error fetching tax codes' : 'No tax codes found'
            "
            :total-pages="data?.taxCodes?.paginatorInfo?.lastPage ?? 0"
            :current-page="data?.taxCodes?.paginatorInfo?.currentPage ?? 1"
            :skeleton="{
                rows: 5,
                cols: 4,
                rowClass,
            }"
            @update:current-page="page = $event"
        >
            <template #header>
                <div>ID</div>
                <div>Code</div>
                <div>Description</div>
                <div>Percentage</div>
            </template>
            <template #default="{ item }">
                <div>{{ item.id }}</div>
                <div>{{ item.code }}</div>
                <div>{{ item.description }}</div>
                <div>{{ item.percentage }}%</div>
            </template>
        </LayoutGrid>
    </div>
</template>
