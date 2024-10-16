<script setup lang="ts">
    import { mdiClose, mdiCreationOutline } from '@mdi/js'
    import type { AISearchTag } from '~/types/searchTag'
    import { useProductsQuery } from '~~/graphql/queries/products.hook'
    import type { ProductSearchInput } from '~~/graphql/types'

    const searchParams = useRouteSearchParams<{
        search?: string
        category?: string
        'ai-search'?: string
    }>()
    const currentPage = useRoutePaginator()

    const search = ref(
        searchParams.value.search || searchParams.value['ai-search'] || '',
    )

    const searchInputFilters = ref<ProductSearchInput['filters'] | null>(null)

    const searchInput = computed<ProductSearchInput>(() => {
        return {
            searchString: searchInputFilters.value
                ? null
                : searchParams.value.search ?? null,
            category: searchParams.value.category ?? null,
            filters: searchInputFilters.value,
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
    const {
        doSearch: doAISearch,
        tags,
        fetching: aiFetching,
    } = useAIProductSearch()

    const checkAndSearch = () => {
        if (search.value.length < 12) {
            return
        } else {
            doAISearch(search.value)
        }
    }

    const onTagDelete = (tag: AISearchTag) => {
        tags.value = tags.value.filter((t) => t !== tag)
    }

    watch(tags, (tgs) => {
        if (!tgs.length) {
            searchInputFilters.value = {}
            return
        }
        const suggestedProducts: string[] = []
        let minPriceInCents: number | null = null
        let maxPriceInCents: number | null = null
        let onSale: boolean | null = null
        let inStock: boolean | null = null
        const categories: string[] = []
        tgs.forEach((t) => {
            switch (t.type) {
                case 'suggestedProducts':
                    suggestedProducts.push(t.value)
                    break
                case 'minPriceInCents':
                    minPriceInCents = parseInt(t.value)
                    break
                case 'maxPriceInCent':
                    maxPriceInCents = parseInt(t.value)
                    break
                case 'onSale':
                    onSale = t.value === 'true'
                    break
                case 'inStock':
                    inStock = t.value === 'true'
                    break
                case 'categories':
                    categories.push(t.value)
                    break
            }
        })
        searchInputFilters.value = {
            suggestedProducts,
            minPriceInCents,
            maxPriceInCents,
            onSale,
            inStock,
            categories,
        }
    })
    const clearSearch = () => {
        search.value = ''
        searchInputFilters.value = {}
        tags.value = []
    }
    const isAISearch = computed(() => {
        return tags.value.length > 0
    })
    if (searchParams.value['ai-search']) {
        doAISearch(searchParams.value['ai-search'])
    }
</script>
<template>
    <div class="h-full pane">
        <div class="container mx-auto flex flex-col h-full">
            <h1 class="text-2xl font-medium py-8">Browse all Products</h1>
            <FormsMixedSearchWithTags />
            <form class="flex" @submit.prevent="doSearch">
                <div class="grow relative">
                    <ControlsInput
                        v-model="search"
                        name="Search"
                        placeholder="Search"
                        class="rounded-l-lg w-full"
                        @keydown.enter="doSearch"
                    />
                    <div
                        class="absolute right-2 top-2 rounded-full hover:bg-secondary-500 cursor-pointer p-1 transition"
                        :class="{
                            'opacity-0': !search,
                            'opacity-100': search,
                        }"
                    >
                        <SvgIcon
                            :icon="mdiClose"
                            size="sm"
                            @click="clearSearch"
                        />
                    </div>
                </div>
                <ButtonsBase
                    class="button-primary px-4 y-2"
                    :rounded="false"
                    @click="doSearch"
                >
                    Search
                </ButtonsBase>
                <ButtonsIcon
                    :icon="mdiCreationOutline"
                    :disabled="!search || search.length < 12"
                    :rounded="false"
                    class="rounded-r-lg px-3"
                    variant="ai"
                    :loading="aiFetching"
                    @click="checkAndSearch"
                />
            </form>
            <WidgetsAISearchTags
                v-if="tags?.length"
                :tags="tags"
                class="flex flex-wrap"
                size="sm"
                tag-class="rounded mr-2 mt-2"
                @delete:tag="onTagDelete"
            />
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
                        :variant="isAISearch ? 'ai' : 'primary'"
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
