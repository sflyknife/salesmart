<script setup lang="ts">
    import { mdiPlus } from '@mdi/js'
    import type { AdminProductFragment } from '~~/graphql/fragments/admin-product-fragment.hook'
    import { useWarehousesQuery } from '~~/graphql/queries/admin/warehouses.hook'
    const props = defineProps<{
        product: AdminProductFragment
    }>()

    const currentPage = useRoutePaginator()
    const { data } = useWarehousesQuery({
        variables: {
            first: 12,
            page: currentPage,
        },
    })
    const stocks = shallowRef<Record<number, number>>({})

    watch(
        () => props.product.stocks,
        (productStocks) => {
            const s: Record<number, number> = {}
            productStocks.forEach((stock) => {
                s[stock.warehouseId] = stock.quantity
            })
            stocks.value = s
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <div>
        <h3 class="text-xl font-medium flex justify-between mb-4">
            <span>Stocks</span>
            <ButtonsIcon :icon="mdiPlus" size="sm" />
        </h3>
        <ProductStock
            v-for="warehouse in data?.adminWarehouses.data"
            :key="warehouse.id"
            class="mb-2"
            :warehouse="warehouse"
            :stock="stocks[warehouse.id] ?? 0"
            :product-id="product.id"
        />
    </div>
</template>
