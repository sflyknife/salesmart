<script setup lang="ts">
    import dayjs from 'dayjs'
    import type { OrderStatusType } from '~/types/order'
    import { useAdminOrdersQuery } from '~~/graphql/queries/admin/orders.hook'
    const currentPage = useRoutePaginator()
    const input = ref({
        search: '',
    })
    const { data, fetching } = useAdminOrdersQuery({
        variables: {
            page: currentPage,
            first: 12,
            input,
        },
        requestPolicy: 'cache-and-network',
    })
    const rowClass =
        'grid-cols-[8rem,10rem,1fr,10rem,6rem,7rem,5rem] gap-4 items-center box-primary text-sm'
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto h-full">
            <LayoutGrid
                :items="data?.adminOrders?.data"
                :row-class="rowClass"
                :current-page="currentPage"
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
