<script setup lang="ts">
    import { mdiWarehouse } from '@mdi/js'
    import { useWarehousesQuery } from '~~/graphql/queries/admin/warehouses.hook'
    const currentPage = useRoutePaginator()
    const rows = 12
    const { data, fetching, error } = useWarehousesQuery({
        variables: {
            first: rows,
            page: currentPage.value,
        },
        requestPolicy: 'cache-and-network',
    })
    const warehouseModalOpen = ref(false)
    const creating = ref(false)
    const rowClass =
        'grid-cols-[1fr,3fr,6rem,7rem] border-b-primary-500/50 py-2 gap-x-4 items-center'
    const onCreate = () => {}
    const onEdit = () => {}
    const onDelete = (id: number) => () => {
        console.log('delete', id)
    }
</script>
<template>
    <div class="h-full flex flex-col">
        <AdminDashboardTitle :icon="mdiWarehouse"
            >warehouse</AdminDashboardTitle
        >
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
            <ButtonsBase @click="warehouseModalOpen = true">
                New warehouse
            </ButtonsBase>
        </form>
        <ClientOnly>
            <LayoutGrid
                v-model:current-page="currentPage"
                :skeleton="{
                    cols: 4,
                    rows,
                }"
                :items="data?.adminWarehouses.data"
                :total-pages="data?.adminWarehouses.paginatorInfo.lastPage"
                :fetching="fetching"
                :row-class="rowClass"
            >
                <template #header>
                    <div>Name</div>
                    <div>Address</div>
                    <div>Description</div>
                    <div></div>
                </template>
                <template #default="{ item }">
                    <div>{{ item.title }}</div>
                    <div>
                        {{
                            item.address
                                ? [
                                      item.address.title,
                                      item.address.address1,
                                      item.address.address2,
                                      item.address.city,
                                      item.address.suburb,
                                      [
                                          item.address.region,
                                          item.address.postcode,
                                      ].join(', '),
                                  ]
                                      .filter((l) => l?.trim())
                                      .join(', ')
                                : ''
                        }}
                    </div>
                    <div class="text-sm max-w-96">
                        {{ item.description }}
                    </div>
                    <div class="text-right">
                        <ButtonsRowActions
                            size="sm"
                            rounded
                            item-name="warehouse"
                            @edit="onEdit"
                            @delete="onDelete(item.id)"
                        />
                    </div>
                </template>
                <template #empty> No warehouse found. </template>
            </LayoutGrid>
            <OverlaysDialog
                v-model="warehouseModalOpen"
                title="New warehouse"
                backdrop
            >
                <Formswarehouse
                    id="warehouse-form"
                    :warehouse-id="null"
                    @submit:create="onCreate"
                />
                <div v-if="error" class="text-red-500">
                    {{ error.message }}
                </div>
                <template #buttons="{ close }">
                    <ButtonsBase
                        variant="secondary"
                        class="mr-2"
                        :disabled="creating"
                        @click="close"
                        >Cancel</ButtonsBase
                    >
                    <ButtonsBase
                        type="submit"
                        form="warehouse-form"
                        :loading="creating"
                        >Save</ButtonsBase
                    >
                </template>
            </OverlaysDialog>
        </ClientOnly>
    </div>
</template>
