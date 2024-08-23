<script setup lang="ts">
    import { useProductsQuery } from '~~/graphql/queries/products.hook'

    const currentPage = useRoutePaginator()

    const { data, error, fetching } = await useProductsQuery({
        variables: {
            page: currentPage,
        },
    })
</script>
<template>
    <div class="h-full pane">
        <div class="container mx-auto flex flex-col h-full">
            <h1 class="text-2xl font-medium py-8">Browse all Products</h1>
            <div v-if="error" class="text-error-500">
                {{ error.message }}
            </div>
            <template v-if="fetching">
                <LayoutGrid
                    :skeleton="{
                        cols: 4,
                        rows: 3,
                        rowClass: 'grid-cols-4 gap-8 w-full h-32',
                    }"
                    :loading="true"
                />
            </template>
            <template v-else-if="data">
                <div class="grid grid-cols-4 gap-8 my-12">
                    <ProductFeatured
                        v-for="product in data.products.data"
                        :key="product.slug"
                        :product="product"
                        variant="primary"
                    />
                </div>
                <LayoutPagination
                    v-model="currentPage"
                    class="w-fit mx-auto"
                    :total-pages="data.products.paginatorInfo.lastPage"
                />
            </template>
        </div>
    </div>
</template>
