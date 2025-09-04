<script setup lang="ts">
    import { mdiCreationOutline } from '@mdi/js'
    import dayjs from 'dayjs'
    import type { OrderStatusType } from '~/types/order'
    import type { AISearchTag } from '~/types/searchTag'
    import { useAdminOrdersQuery } from '~~/graphql/queries/admin/orders.hook'
    import {
        QueryAdminOrdersOrderByColumn,
        SortOrder,
        type OrderSearchInput,
    } from '~~/graphql/types'
    const currentPage = useRoutePaginator()
    // const urlSearch = useRouteSearchParams<{
    //     search?: string
    //     status?: string
    // }>()
    const search = ref('')
    const status = ref('pending')
    // const inputRef = ref({
    //     search: urlSearch.value.search || '',
    //     status: urlSearch.value.status || 'pending',
    // })

    const messageStore = useMessageStore()
    const searchInput = ref<OrderSearchInput>({})

    const {
        doSearch: doAISearch,
        tags,
        fetching: aiFetching,
    } = useAIOrderSearch()

    const doSearch = () => {
        searchInput.value = {
            search: search.value,
        }
    }

    const rows = 12
    const { data, fetching, executeQuery } = useAdminOrdersQuery({
        variables: {
            page: currentPage,
            first: rows,
            input: searchInput,
            orderBy: [
                {
                    column: QueryAdminOrdersOrderByColumn.CreatedAt,
                    order: SortOrder.Desc,
                },
            ],
        },
        requestPolicy: 'cache-and-network',
    })

    const supportedStatus = [
        'pending',
        'processing',
        'dispatched',
        'delivered',
        'cancelled',
    ]

    // const doSearch = () => {
    //     currentPage.value = 1
    //     inputRef.value = {
    //         search: search.value,
    //         status: status.value,
    //     }
    //     urlSearch.value = {
    //         search: search.value,
    //         status: status.value,
    //     }
    //     executeQuery({})
    // }

    const onStatusChange = (e: Event) => {
        const target = e.target as HTMLSelectElement
        status.value = target.value
        console.log(status.value, target.value)
        doSearch()
    }

    const checkAndSearch = () => {
        if (search.value.length < 12) {
            messageStore.fireToastMessage({
                message:
                    'To use AI search, please describe the product in at least 15 characters',
                type: 'error',
            })
        } else {
            doAISearch(search.value)
        }
    }

    const onTagDelete = (tag: AISearchTag) => {
        tags.value = tags.value.filter((t) => t !== tag)
    }

    const clearSearch = () => {
        search.value = ''
    }

    watch(tags, (tgs) => {
        if (!tgs.length) {
            searchInput.value = {}
            return
        }
        //         startTimestamp: Timestamp
        //   endTimestamp: Timestamp
        //   minTotal: Int
        //   maxTotal: Int
        //   status: [String!]
        const status: string[] | null = []
        let minTotal: number | null = null
        let maxTotal: number | null = null
        let startTimestamp: number | null = null
        let endTimestamp: number | null = null
        tgs.forEach((t) => {
            switch (t.type) {
                case 'minTotalInCents':
                    minTotal = parseInt(t.value)
                    break
                case 'maxTotalInCents':
                    maxTotal = parseInt(t.value)
                    break
                case 'startTimestamp':
                    startTimestamp = parseInt(t.value)
                    break
                case 'endTimestamp':
                    endTimestamp = parseInt(t.value)
                    break
                case 'status':
                    status.push(t.value)
                    break
            }
        })
        searchInput.value = {
            filter: {
                minTotal,
                maxTotal,
                startTimestamp,
                endTimestamp,
                status: status.length ? status : null,
            },
        }
    })
    const rowClass =
        'grid-cols-[8rem,10rem,1fr,10rem,6rem,7rem,5rem] gap-4 items-center box-primary text-sm'
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto h-full">
            <form class="flex w-full mb-4" @submit.prevent>
                <ControlsInput
                    v-model="search"
                    name="Search"
                    placeholder="Search"
                    class="rounded-l-lg grow"
                    clearable
                    @keydown.enter="doSearch"
                />
                <ControlsSelect
                    v-model="status"
                    class="hidden"
                    @change="onStatusChange"
                >
                    <option value="">All</option>
                    <option
                        v-for="item in supportedStatus"
                        :key="item"
                        :value="item"
                        :selected="item === status"
                    >
                        {{ item[0]!.toUpperCase() + item.slice(1) }}
                    </option>
                </ControlsSelect>
                <button class="button-primary px-4 y-2" @click="executeQuery">
                    Search
                </button>
                <ButtonsIcon
                    :icon="mdiCreationOutline"
                    :rounded="false"
                    class="rounded-r-lg px-3"
                    variant="ai"
                    :loading="aiFetching"
                    tooltip="AI Search. Try to describe the order you want to search for, eg: Orders from greater than $100"
                    tooltip-alignment="end"
                    @click="checkAndSearch"
                />
                <span @click="clearSearch"></span>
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
                :items="data?.adminOrders?.data"
                :row-class="rowClass"
                :total-pages="data?.adminOrders?.paginatorInfo?.lastPage"
                :fetching="fetching"
                :skeleton="{ cols: 7, rows: 5, rowClass: 'h-24 pb-2' }"
                item-row-class="pane-secondary grid mb-2 p-1 rounded-lg"
                header-class="mb-2 pb-2 px-1"
                emtpy-text="No orders available"
            >
                <template #header>
                    <div></div>
                    <div>Order#</div>
                    <div>Customer</div>
                    <div>Status</div>
                    <div class="text-right">Total</div>
                    <div class="text-end">Date</div>
                    <div></div>
                </template>
                <template #default="{ item }">
                    <div>
                        <ShopOrderPreview
                            class="rounded p-1 overflow-hidden aspect-[4/3]"
                            :items="item.items.data"
                        />
                    </div>
                    <div>{{ item.orderNumber }}</div>
                    <div>
                        <p>
                            {{ item.customer.firstName }}
                            {{ item.customer.lastName }}
                        </p>
                        <p>
                            {{ item.customer.email }}
                        </p>
                        <p>
                            {{ item.customer.profile.phone }}
                        </p>
                    </div>
                    <div>
                        <LabelsOrderStatus
                            :status="item.status as OrderStatusType"
                        />
                    </div>
                    <div class="text-right">
                        <LabelsMoney :value="item.grandTotal"></LabelsMoney>
                    </div>
                    <div class="whitespace-pre-line text-right">
                        {{ dayjs(item.createdAt).format('ll \n LT') }}
                    </div>
                    <div class="text-right pr-1">
                        <ButtonsBase
                            variant="primary"
                            @click="
                                navigateTo(
                                    `/dashboard/orders/${item.orderNumber}`,
                                )
                            "
                            >View</ButtonsBase
                        >
                    </div>
                </template>
            </LayoutGrid>
        </div>
    </div>
</template>
