<script setup lang="ts">
    import { useRoutePaginator } from '#imports'
    import { mdiTruckCargoContainer } from '@mdi/js'
    import type { ShippingMethodFragment } from '~~/graphql/fragments/shipping-method-fragment.hook'
    import { useAdminShippingMethodDeleteMutation } from '~~/graphql/mutations/admin/shipping-method-delete.hook'
    import { useAdminShippingMethodsQuery } from '~~/graphql/queries/admin/shipping-methods.hook'
    const currentPage = useRoutePaginator()
    const rowsPerPage = 20

    const {
        data,
        fetching,
        executeQuery: fetchShippingMethods,
    } = useAdminShippingMethodsQuery({
        variables: {
            first: rowsPerPage,
            page: currentPage,
        },
        requestPolicy: 'cache-and-network',
    })
    const { executeMutation: deleteShippingMethod } =
        useAdminShippingMethodDeleteMutation()
    const messageStore = useMessageStore()
    const confirmationStore = useConfirmationStore()
    const rowClass =
        'grid-cols-[1fr,3fr,6rem,6rem,6rem,6rem,7rem] border-b-primary-500/50 py-2 gap-x-4 items-center'

    const selectedShipping = shallowRef<ShippingMethodFragment | null>(null)
    const dialogOpen = ref(false)

    const onEdit = (item: ShippingMethodFragment | null) => {
        selectedShipping.value = item
        dialogOpen.value = true
    }

    const onDelete = (id: number) => {
        confirmationStore.openConfirmation({
            title: 'Delete Shipping Method',
            content: 'Are you sure you want to delete this shipping method?',
            actionText: 'Delete',
            variant: 'danger',
            callback: () => {
                confirmationStore.busy = true
                deleteShippingMethod({
                    id,
                })
                    .then((resp) => {
                        if (resp.data?.adminShippingMethodDelete) {
                            messageStore.fireToastMessage({
                                message: 'Shipping method deleted',
                                type: 'success',
                            })
                            confirmationStore.close()
                            fetchShippingMethods({
                                variables: {
                                    first: rowsPerPage,
                                    page: currentPage,
                                },
                            })
                        }
                    })
                    .finally(() => {
                        confirmationStore.busy = false
                    })
            },
        })
    }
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
            <ButtonsBase @click="onEdit(null)">
                New Shipping Method
            </ButtonsBase>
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
                    <div class="text-right">Price</div>
                    <div>Max Distance</div>
                    <div>Max Weight</div>
                    <div class="text-right">Min Total</div>
                    <div></div>
                </template>
                <template #default="{ item }">
                    <div>{{ item.title }}</div>
                    <div class="text-sm">
                        {{ item.description }}
                    </div>
                    <div class="text-right">
                        <LabelsMoney :value="item.price" />
                    </div>
                    <div>
                        {{ item.maxDistance ? `${item.maxDistance} km` : '' }}
                    </div>
                    <div>{{ item.maxWeight ? `${item.maxWeight} g` : '' }}</div>
                    <div class="text-right">
                        <LabelsMoney :value="item.minTotal" />
                    </div>
                    <ButtonsRowActions
                        size="sm"
                        rounded
                        class="w-fit justify-self-end"
                        @delete="onDelete(item.id)"
                        @edit="onEdit(item)"
                    />
                </template>
                <template #empty> No shipping methods available. </template>
            </LayoutGrid>
            <DialogsShippingMethodEdit
                v-model="dialogOpen"
                :shipping-method="selectedShipping"
            />
        </ClientOnly>
    </div>
</template>
