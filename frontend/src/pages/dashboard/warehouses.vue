<script setup lang="ts">
    import { mdiWarehouse } from '@mdi/js'
    import type { WarehouseFragment } from '~~/graphql/fragments/warehouse-fragment.hook'
    import { useWarehousesQuery } from '~~/graphql/queries/admin/warehouses.hook'
    const currentPage = useRoutePaginator()
    const rows = 12
    const { data, fetching } = useWarehousesQuery({
        variables: {
            first: rows,
            page: currentPage.value,
        },
        requestPolicy: 'cache-and-network',
    })
    const editingWarehouse = ref<WarehouseFragment | null>(null)

    const warehouseModalOpen = ref(false)
    const rowClass =
        'grid-cols-[8rem,1fr,3fr,6rem,7rem] border-b-primary-500/50 py-2 gap-x-4 items-center'
    const onDelete = (id: number) => () => {
        console.log('delete', id)
    }
    const onEdit = (w: WarehouseFragment) => {
        editingWarehouse.value = w
        warehouseModalOpen.value = true
    }
    const onCreate = () => {
        editingWarehouse.value = null
        warehouseModalOpen.value = true
    }
</script>
<template>
    <div class="h-full flex flex-col">
        <AdminDashboardTitle :icon="mdiWarehouse"
            >Warehouse</AdminDashboardTitle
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
            <ButtonsBase @click="onCreate"> New warehouse </ButtonsBase>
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
                    <div></div>
                    <div>Name</div>
                    <div>Address</div>
                    <div>Description</div>
                    <div></div>
                </template>
                <template #default="{ item }">
                    <div>
                        <UploadedImage
                            :src="item.image?.path"
                            class="aspect-square block rounded pane-secondary"
                            rounded
                        />
                    </div>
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
                            @edit="onEdit(item)"
                            @delete="onDelete(item.id)"
                        />
                    </div>
                </template>
                <template #empty> No warehouse found. </template>
            </LayoutGrid>
            <DialogsWarehouseEdit
                v-model="warehouseModalOpen"
                :warehouse="editingWarehouse"
            />
        </ClientOnly>
    </div>
</template>
