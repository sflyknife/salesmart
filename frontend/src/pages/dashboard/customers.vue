<script setup lang="ts">
    import { mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    import { useAdminCustomersQuery } from '~~/graphql/queries/admin/admin-customers.hook'
    import dayjs from 'dayjs'
    const searchString = ref('')

    const currentPage = useRoutePaginator()
    const rows = 12
    const { data, executeQuery, fetching } = useAdminCustomersQuery({
        variables: {
            page: currentPage,
            first: rows,
        },
    })

    const onSearchClick = () => {
        executeQuery({ searchString: searchString.value })
    }
    const rowClass =
        'grid-cols-[8rem,1fr,3fr,auto,7rem] gap-4 border-b-primary-500/50 py-2 items-center'
</script>
<template>
    <div class="h-full flex flex-col">
        <form class="flex" @submit.prevent>
            <ControlsInput
                v-model="searchString"
                name="Search"
                placeholder="Search"
                class="rounded-l-lg"
            />
            <button
                class="button-primary px-4 py-2 rounded-r-lg"
                @click="onSearchClick"
            >
                Search
            </button>
            <div class="flex-grow"></div>
            <ButtonsBase> New Customer </ButtonsBase>
        </form>
        <ClientOnly>
            <div class="flex flex-col flex-grow pt-4 text-sm">
                <LayoutGrid
                    v-model:current-page="currentPage"
                    :skeleton="{ cols: 5, rows, rowClass: 'h-28' }"
                    :row-class="rowClass"
                    :total-pages="data?.customers.paginatorInfo.lastPage"
                    :fetching="fetching"
                    :items="data?.customers.data"
                    emtpy-text="No customers available."
                >
                    <template #header>
                        <div></div>
                        <div>Name</div>
                        <div>Email</div>
                        <div>Reg Date</div>
                        <div>&nbsp;</div>
                    </template>
                    <template #default="{ item }">
                        <div class="text-secondary-500">
                            <UploadedImage
                                class="block w-full aspect-[4/3] object-contain bg-secondary-100 mix-blend-multiply rounded"
                                :src="item.profile?.image?.path"
                            />
                        </div>
                        <div>{{ item.firstName }} {{ item.lastName }}</div>
                        <div>{{ item.email }}</div>
                        <div>
                            {{
                                dayjs(item.createdAt)
                                    .format('L LT')
                                    .toLowerCase()
                            }}
                        </div>
                        <div class="justify-end flex items-center">
                            <ButtonsIcon
                                size="sm"
                                :icon="mdiPencil"
                                :rounded="false"
                                class="rounded-l mr-[1px]"
                            />
                            <ButtonsIcon
                                size="sm"
                                variant="error"
                                :icon="mdiTrashCanOutline"
                                :rounded="false"
                                class="rounded-r"
                            />
                        </div>
                    </template>
                </LayoutGrid>
            </div>
        </ClientOnly>
    </div>
</template>
