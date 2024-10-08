<script setup lang="ts">
    import {
        mdiCreationOutline,
        mdiCubeOutline,
        mdiNoteEditOutline,
        mdiTagCheck,
        mdiTagOffOutline,
    } from '@mdi/js'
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
</script>
<template>
    <div>
        <AdminDashboardTitle :icon="mdiCubeOutline"
            >Products</AdminDashboardTitle
        >
        <form class="flex" @submit.prevent>
            <ControlsInput
                v-model="searchString"
                name="Search"
                placeholder="Search"
                class="rounded-l-lg"
                @keydown.enter="doSearch"
            />
            <button
                class="button-primary px-4 y-2 rounded-r-lg"
                @click="doSearch"
            >
                Search
            </button>
            <div class="flex-grow"></div>
            <div class="flex">
                <ButtonsBase
                    :rounded="false"
                    class="rounded-l"
                    @click="router.push(`${baseUrl}/new`)"
                >
                    <SvgIcon :icon="mdiNoteEditOutline" class="inline-block" />
                    New Product
                </ButtonsBase>
                <ButtonsBase
                    variant="ai"
                    :rounded="false"
                    class="rounded-r"
                    @click="aiNewProductModalOpen = true"
                >
                    <SvgIcon :icon="mdiCreationOutline" class="inline-block" />
                    New Product
                </ButtonsBase>
            </div>
        </form>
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
