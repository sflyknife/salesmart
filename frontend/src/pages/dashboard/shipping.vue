<script setup lang="ts">
    import { useRoutePaginator } from '#imports'
    import { mdiTruckCargoContainer } from '@mdi/js'
    import { useAdminShippingMethodsQuery } from '~~/graphql/queries/admin/shipping-methods.hook'
    const currentPage = useRoutePaginator()
    const rowsPerPage = 20

    const { data, fetching } = useAdminShippingMethodsQuery({
        variables: {
            first: rowsPerPage,
            page: currentPage,
        },
    })
    const rowClass =
        'grid-cols-[1fr,3fr,6rem,6rem] border-b-primary-500/50 py-2 gap-x-4'
</script>
<template>
    <div class="h-full flex flex-col">
        <AdminDashboardTitle :icon="mdiTruckCargoContainer">
            Shipping
        </AdminDashboardTitle>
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
            <ButtonsBase> New Shipping Method </ButtonsBase>
        </form>
        <ClientOnly>
            <LayoutGrid
                v-model:current-page="currentPage"
                :skeleton="{
                    cols: 4,
                    rows: rowsPerPage,
                    rowClass: 'py-2',
                }"
                :items="data?.adminShippingMethods.data"
                :total-pages="data?.adminShippingMethods.paginatorInfo.lastPage"
                :fetching="fetching"
                :row-class="rowClass"
            >
                <template #header>
                    <div>Name</div>
                    <div>Description</div>
                    <div>Price</div>
                    <div></div>
                </template>
                <template #default="{ item }">
                    <div>{{ item.title }}</div>
                    <div class="text-sm">
                        {{ item.description }}
                    </div>
                    <div>
                        <LabelsMoney :value="item.price" />
                    </div>
                    <div class="text-right">
                        <ButtonsRowActions />
                    </div>
                </template>
                <template #empty> No shipping methods available. </template>
            </LayoutGrid>
        </ClientOnly>
    </div>
</template>
