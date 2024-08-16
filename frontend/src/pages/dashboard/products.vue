<script setup lang="ts">
    import { ref } from 'vue'
    import { useProductsQuery } from '~~/graphql/queries/products.hook'
    const rows = 12
    const currentPage = useRoutePaginator()
    const productModalOpen = ref(false)

    const { data, fetching } = useProductsQuery({
        variables: {
            first: rows,
            page: currentPage,
        },
    })
    const rowClass =
        'grid-cols-[8rem,1fr,3fr,auto,7rem] gap-4 border-b-primary-500/50 py-2 items-center'
</script>
<template>
    <div>
        <form class="flex" @submit.prevent>
            <ControlsInput
                name="Search"
                placeholder="Search"
                class="rounded-l-lg"
            />
            <button class="button-primary px-4 py-2 rounded-r-lg">
                Search
            </button>
            <div class="flex-grow"></div>
            <ButtonsBase @click="productModalOpen = true">
                New Product
            </ButtonsBase>
        </form>
        <LayoutGrid
            v-model:current-page="currentPage"
            :skeleton="{ cols: 5, rows, rowClass: 'h-28' }"
            :row-class="rowClass"
            :total-pages="data?.products.paginatorInfo.lastPage"
            :fetching="fetching"
            :items="data?.products.data"
            emtpy-text="No products available."
        >
            <template #header>
                <div></div>
                <div>Name</div>
                <div>Price</div>
                <div>Stock</div>
                <div>&nbsp;</div>
            </template>
            <template #default="{ item }">
                <div class="text-secondary-500">
                    <UploadedImage
                        :src="item.primaryImage?.path"
                        alt="Product Image"
                        class="w-20 h-20 object-cover rounded-lg"
                    />
                </div>
                <div>{{ item.title }}</div>
                <div>{{ 0 }}</div>
                <div>{{ 0 }}</div>
                <div class="flex items-center justify-end">
                    <ButtonsRowEdit />
                </div>
            </template>
        </LayoutGrid>

        <OverlaysDialog v-model="productModalOpen" title="New product">
            Hi
        </OverlaysDialog>
    </div>
</template>
