<script setup lang="ts">
    import {
        mdiClose,
        mdiCreationOutline,
        mdiCubeOutline,
        mdiNoteEditOutline,
        mdiTagCheck,
        mdiTagOffOutline,
    } from '@mdi/js'
    import type { AISearchTag } from '~/types/searchTag'
    import type { ProductListFragment } from '~~/graphql/fragments/product-list-fragment.hook'
    import { useAdminProductDeleteMutation } from '~~/graphql/mutations/admin/product-delete.hook'
    import { useAdminProductsQuery } from '~~/graphql/queries/admin/products.hook'
    import type { ProductSearchInput } from '~~/graphql/types'

    const rows = 12
    const currentPage = useRoutePaginator()
    const baseUrl = '/dashboard/products'
    const searchString = ref('')
    const searchInput = ref<ProductSearchInput>({})
    const aiNewProductModalOpen = ref(false)
    const {
        doSearch: doAISearch,
        tags,
        fetching: aiFetching,
    } = useAIProductSearch()

    const { data, fetching, error, executeQuery } = useAdminProductsQuery({
        variables: {
            first: rows,
            page: currentPage,
            input: searchInput,
        },
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: deleteProduct } = useAdminProductDeleteMutation()
    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()

    const router = useRouter()
    const rowClass =
        'grid-cols-[8rem,1fr,3fr,4rem,4rem,4rem,6rem] gap-4 py-2 border-b-primary-500/50 items-center'

    const doSearch = () => {
        searchInput.value = {
            searchString: searchString.value,
        }
    }

    const checkAndSearch = () => {
        if (searchString.value.length < 12) {
            messageStore.fireToastMessage({
                message:
                    'To use AI search, please describe the product in at least 15 characters',
                type: 'error',
            })
        } else {
            doAISearch(searchString.value)
        }
    }

    const onTagDelete = (tag: AISearchTag) => {
        tags.value = tags.value.filter((t) => t !== tag)
    }

    const onEdit = (item: ProductListFragment) => {
        router.push(`${baseUrl}/${item.id}`)
    }
    const onDelete = (item: ProductListFragment) => {
        confirmationStore.openConfirmation({
            title: 'Delete Product',
            content: 'Are you sure you want to delete this product?',
            actionText: 'Delete',
            variant: 'danger',
            callback: (close) => {
                confirmationStore.busy = true
                deleteProduct({
                    id: item.id,
                })
                    .then((resp) => {
                        if (resp.data?.adminProductDelete) {
                            messageStore.fireToastMessage({
                                message: 'Product deleted successfully',
                                type: 'success',
                            })
                            executeQuery({
                                variables: {
                                    first: rows,
                                    page: currentPage,
                                },
                            })
                            close()
                        } else {
                            throw new Error('Failed to delete product')
                        }
                        return resp
                    })
                    .catch(() => {
                        messageStore.fireToastMessage({
                            message: 'Failed to delete product',
                            type: 'error',
                        })
                    })
                    .finally(() => {
                        confirmationStore.busy = false
                    })
            },
        })
    }
    watch(tags, (tgs) => {
        if (!tgs.length) {
            searchInput.value = {}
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
        searchInput.value = {
            filters: {
                suggestedProducts,
                minPriceInCents,
                maxPriceInCents,
                onSale,
                inStock,
                categories,
            },
        }
    })
    const clearSearch = () => {
        searchString.value = ''
        searchInput.value = {}
        tags.value = []
    }
</script>
<template>
    <div>
        <AdminDashboardTitle
            :icon="mdiCubeOutline"
            class="flex justify-between items-center"
        >
            Products
            <div class="flex-grow"></div>
            <div class="flex ml-24">
                <ButtonsBase
                    :rounded="false"
                    class="rounded-l-lg"
                    @click="router.push(`${baseUrl}/new`)"
                >
                    <SvgIcon :icon="mdiNoteEditOutline" class="inline-block" />
                    New Product
                </ButtonsBase>
                <ButtonsBase
                    variant="ai"
                    :rounded="false"
                    class="rounded-r-lg"
                    @click="aiNewProductModalOpen = true"
                >
                    <SvgIcon :icon="mdiCreationOutline" class="inline-block" />
                    New Product
                </ButtonsBase>
            </div>
        </AdminDashboardTitle>
        <form class="flex w-full" @submit.prevent>
            <div class="grow relative">
                <ControlsInput
                    v-model="searchString"
                    name="Search"
                    placeholder="Search"
                    class="rounded-l-lg w-full"
                    @keydown.enter="doSearch"
                />
                <div
                    class="absolute right-2 top-2 rounded-full hover:bg-secondary-500 cursor-pointer p-1 transition"
                    :class="{
                        'opacity-0': !searchString,
                        'opacity-100': searchString,
                    }"
                >
                    <SvgIcon :icon="mdiClose" size="sm" @click="clearSearch" />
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
                :disabled="!searchString || searchString.length < 12"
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
        <LayoutGrid
            v-model:current-page="currentPage"
            :skeleton="{ cols: 7, rows, rowClass: 'h-28' }"
            :row-class="rowClass"
            :total-pages="data?.adminProducts.paginatorInfo.lastPage"
            :fetching="fetching"
            :items="data?.adminProducts.data"
            emtpy-text="No products available."
        >
            <template #header>
                <div></div>
                <div>Name</div>
                <div class="text-right">Price</div>
                <div class="text-right">On Sale</div>
                <div class="text-right">Sold</div>
                <div class="text-right">Stock</div>
                <div>&nbsp;</div>
            </template>
            <template #default="{ item }">
                <div class="text-secondary-500 relative pane-secondary rounded">
                    <UploadedImage
                        :src="item.primaryImage?.path"
                        :alt="item.title"
                        class="image-grid"
                        object-fit="cover"
                    />
                    <div
                        class="absolute top-0 left-0 text-white text-xs rounded-tl rounded-br p-1 leading-none"
                        :class="{
                            'bg-green-500': item.liveAt,
                            'bg-red-500': !item.liveAt,
                        }"
                    >
                        {{ item.liveAt ? 'Live' : 'Draft' }}
                    </div>
                </div>
                <div>{{ item.title }}</div>
                <div class="text-right">
                    <LabelsMoney
                        :value="item.salePrice || item.price"
                    /><template v-if="item.salePrice">
                        /
                        <LabelsMoney
                            v-if="item.salePrice"
                            class="line-through"
                            :value="item.price"
                        />
                    </template>
                </div>
                <div class="text-right">
                    <SvgIcon
                        :class="{
                            'inline-block': true,
                            'text-green-500': item.onSale,
                            'text-red-500': !item.onSale,
                        }"
                        :icon="item.onSale ? mdiTagCheck : mdiTagOffOutline"
                    />
                </div>
                <!-- Todo fetch stock and sale data separately-->
                <div class="text-right">{{ 0 }}</div>
                <div
                    class="text-right"
                    :class="
                        item.stocks.every((s) => s.quantity === 0)
                            ? 'label-error'
                            : 'label-primary'
                    "
                >
                    {{
                        item.stocks.reduce(
                            (acc, current) => acc + current.quantity,
                            0,
                        )
                    }}
                </div>
                <div class="flex items-center justify-end">
                    <ButtonsRowActions
                        size="sm"
                        rounded
                        @delete="onDelete(item)"
                        @edit="onEdit(item)"
                    />
                </div>
            </template>
        </LayoutGrid>
        {{ error?.message }}
        <DialogsAINewProduct
            v-model="aiNewProductModalOpen"
            default-prompt=""
            @created="navigateTo(`/dashboard/products/${$event}`)"
        />
    </div>
</template>
