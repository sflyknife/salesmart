<script setup lang="ts">
    import { mdiClose, mdiCreationOutline } from '@mdi/js'
    import dayjs from 'dayjs'
    import type { OrderStatusType } from '~/types/order'
    import type { AISearchTag } from '~/types/searchTag'
    import { useOrdersQuery } from '~~/graphql/queries/orders.hook'
    import type { OrderSearchInput } from '~~/graphql/types'
    const currentPage = useRoutePaginator()
    const searchString = ref('')
    const messageStore = useMessageStore()
    const searchInput = ref<OrderSearchInput>({})

    const {
        doSearch: doAISearch,
        tags,
        fetching: aiFetching,
    } = useAIOrderSearch()

    const doSearch = () => {
        searchInput.value = {
            search: searchString.value,
        }
    }

    const { data, fetching } = useOrdersQuery({
        variables: {
            page: currentPage,
            first: 12,
            input: searchInput,
        },
        requestPolicy: 'cache-and-network',
    })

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

    const clearSearch = () => {
        searchString.value = ''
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
        'grid-cols-[10rem,1fr,10rem,6rem,6rem,7rem,5rem] gap-4 items-center box-primary'
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto h-full">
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
                    :disabled="!searchString || searchString.length < 12"
                    :rounded="false"
                    class="rounded-r-lg px-3"
                    variant="ai"
                    :loading="aiFetching"
                    tooltip="AI Search. Try to describe the order you want to search for, eg: Orders from greater than $100"
                    tooltip-alignment="end"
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
                :items="data?.orders?.data"
                :row-class="rowClass"
                :current-page="currentPage"
                :total-pages="data?.orders?.paginatorInfo?.lastPage"
                :fetching="fetching"
                :skeleton="{ cols: 7, rows: 5, rowClass: 'h-24 pb-2' }"
                item-row-class="pane-secondary grid mb-2 p-1 rounded-lg"
                header-class="mb-2 pb-2 px-1"
                emtpy-text="No orders available"
            >
                <template #header>
                    <div></div>
                    <div>Order#</div>
                    <div>Status</div>
                    <div>Shipping</div>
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
                        <LabelsOrderStatus
                            :status="item.status as OrderStatusType"
                        />
                    </div>
                    <div>
                        {{ item.snapshot.shippingMethod.title }}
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
                                    `/dashboard/my-orders/${item.orderNumber}`,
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
