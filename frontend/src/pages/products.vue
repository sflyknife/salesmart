<script setup lang="ts">
    import { useProductsQuery } from '~~/graphql/queries/products.hook'
    import type { ProductSearchInput } from '~~/graphql/types'

    const searchParams = useRouteSearchParams<{
        search?: string
        category?: string
    }>()
    const currentPage = useRoutePaginator()

    const search = ref(searchParams.value.search ?? '')

    const searchInput = computed<ProductSearchInput>(() => {
        return {
            searchString: searchParams.value.search ?? null,
            category: searchParams.value.category ?? null,
        }
    })

    const { data, error, fetching } = await useProductsQuery({
        variables: {
            page: currentPage,
            input: searchInput,
        },
        requestPolicy: 'cache-and-network',
    })
    const doSearch = () => {
        currentPage.value = 1
        searchParams.value = {
            ...searchParams.value,
            search: search.value,
        }
    }
</script>
<template>
    <div class="h-full pane">
        <div class="container mx-auto flex flex-col h-full">
            <h1 class="text-2xl font-medium py-8">Browse all Products</h1>
            <form class="flex" @submit.prevent="doSearch">
                <ControlsInput
                    v-model="search"
                    name="Search"
                    placeholder="Search"
                    class="rounded-l-lg"
                    clearable
                    @keydown.enter="doSearch"
                />
                <ButtonsBase
                    type="submit"
                    class="rounded-r-lg"
                    variant="primary"
                    :rounded="false"
                >
                    Search Products
                </ButtonsBase>
            </form>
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
                    v-if="data.products.paginatorInfo.total"
                    v-model="currentPage"
                    class="w-fit mx-auto"
                    :total-pages="data.products.paginatorInfo.lastPage"
                />
                <div v-else>
                    <div class="text-center text-lg label-seoncdary">
                        No products
                        {{
                            searchParams.search
                                ? `
                            mathing "${searchParams.search}"`
                                : 'available'
                        }}
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>
