<script setup lang="ts">
    import { useProductsQuery } from '~~/graphql/queries/products.hook'
    import type { ProductSearchInput } from '~~/graphql/types'

    const searchParams = useRouteSearchParams<{
        search?: string
        category?: string
        type?: 'fast' | 'ai'
    }>()
    const currentPage = useRoutePaginator()

    const searchInput = shallowRef<ProductSearchInput | null>(null)

    const { data, error, fetching } = await useProductsQuery({
        variables: {
            page: currentPage,
            input: searchInput,
            first: 16,
        },
        requestPolicy: 'cache-and-network',
    })
</script>
<template>
    <div class="h-full pane">
        <div class="container mx-auto flex flex-col h-full">
            <h1 class="text-2xl font-medium py-8">Browse all Products</h1>
            <FormsProductMixedSearchWithTags
                :fetching="fetching"
                :initial-category="searchParams.category"
                :initial-search-string="searchParams.search"
                :initial-type="searchParams.type"
                @search="searchInput = $event"
            />
            <div v-if="error" class="text-error-500">
                {{ error.message }}
            </div>
            <template v-if="fetching">
                <LayoutGrid
                    :skeleton="{
                        cols: 4,
                        rows: 3,
                        rowClass:
                            'grid-cols-2 md:grid-cols-4 sm:grid-cols-3 gap-8 w-full h-32',
                    }"
                    :loading="true"
                />
            </template>
            <template v-else-if="data">
                <div
                    class="grid grid-cols-2 md:grid-cols-4 sm:grid-cols-3 gap-8 my-12"
                >
                    <ProductFeatured
                        v-for="product in data.products.data"
                        :key="product.slug"
                        :product="product"
                        :variant="searchInput?.filters ? 'ai' : 'primary'"
                    />
                </div>
                <LayoutPagination
                    v-if="data.products.paginatorInfo.total"
                    v-model="currentPage"
                    class="w-fit mx-auto mb-20"
                    :total-pages="data.products.paginatorInfo.lastPage"
                />
                <div v-else>
                    <div class="text-center text-lg label-seoncdary">
                        <div v-if="!searchInput?.filters">
                            No products
                            {{
                                searchParams.search
                                    ? `
                            mathing "${searchParams.search}"`
                                    : 'available'
                            }}
                        </div>
                        <div v-else class="w-fit mx-auto">
                            Oops... It looks like our AI assistant could'n find
                            you a product. Try to describe it again in details.
                            <br />
                            For exmaple, if you'd like to search for a recipe,
                            use "A <b>Recipe of</b> <i>your recipe</i>".
                            <br />
                            <p class="text-left mt-4">
                                Here are some more exmaples:
                            </p>
                            <ul class="text-left text-sm">
                                <li>A recipe of Japanese cheesecake</li>
                                <li>Fruits rich in Vitamin C</li>
                                <li>Something for a tasty salad</li>
                                <li>Something to clean my kitchen</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>
