<script setup lang="ts">
    import dayjs from 'dayjs'
    import type { OrderStatusType } from '~/types/order'
    import { useOrderQuery } from '~~/graphql/queries/order.hook'

    const route = useRoute()
    const orderNumber = route.params.num as string
    const { data, error } = useOrderQuery({
        variables: {
            orderNumber: orderNumber,
        },
        requestPolicy: 'cache-and-network',
    })
    const selectedItems = ref<Record<number, boolean>>({})
    const refundModalOpen = ref(false)
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto h-full">
            <template v-if="data?.order">
                <div>
                    <AdminDashboardTitle
                        >Order #{{ orderNumber }}
                        <span class="capitalize"
                            >({{ data.order.status }})
                        </span>
                    </AdminDashboardTitle>
                    <ShopOrderTracking
                        v-for="(dispatch, index) in data.order.dispatches.data"
                        :key="dispatch.id"
                        is-admin
                        :solo="data.order.dispatches.data.length === 1"
                        :index="index"
                        :dispatch="dispatch"
                        class="mb-2"
                    />
                    <div
                        class="grid grid-cols-2 pane-secondary p-4 rounded-lg mt-4"
                    >
                        <div class="col-span-2 mb-2">
                            <div class="flex justify-between">
                                <div>
                                    <p>
                                        Order Date:
                                        {{
                                            dayjs(data.order.createdAt).format(
                                                'ddd ll',
                                            )
                                        }}
                                        {{
                                            dayjs(data.order.createdAt)
                                                .format('LT')
                                                .toLocaleLowerCase()
                                        }}
                                        <LabelsOrderStatus
                                            class="font-medium"
                                            :status="
                                                data.order
                                                    .status as OrderStatusType
                                            "
                                        />
                                    </p>
                                </div>
                                <div class="flex">
                                    <ButtonsOrderConfirm
                                        v-if="data.order.status === 'pending'"
                                        :rounded="false"
                                        :order-number="orderNumber"
                                        class="rounded-l mr-[1px]"
                                    />
                                    <ButtonsOrderCancel
                                        v-if="
                                            ![
                                                'dispatched',
                                                'delivered',
                                                'cancelled',
                                            ].includes(data.order.status)
                                        "
                                        :rounded="
                                            data.order.status !== 'pending'
                                        "
                                        :class="{
                                            'rounded-r':
                                                data.order.status === 'pending',
                                        }"
                                        :order-number="orderNumber"
                                        is-admin
                                    />
                                    <ButtonsOrderDelivered
                                        v-if="
                                            data.order.status === 'dispatched'
                                        "
                                        :order-number="orderNumber"
                                    />
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="label-primary font-medium text-xl mb-4">
                                Shipping Address
                            </h3>
                            <LayoutAddress
                                :address="data.order.shippingAddress"
                            />
                        </div>
                        <div>
                            <h3 class="label-primary font-medium text-xl mb-4">
                                Billing Address
                            </h3>
                            <LayoutAddress
                                :address="data.order.billingAddress"
                            />
                        </div>
                    </div>
                    <ShopOrderRefunds
                        v-if="data.order.refunds.data.length"
                        class="p-4 pane-primary rounded mt-4"
                        :refunds="data.order.refunds.data"
                    />
                    <div>
                        <h3 class="label-primary font-medium text-xl my-4">
                            Order Items
                        </h3>
                        <FormsOrderDispatch
                            v-if="data.order.status === 'processing'"
                            :order-number="data.order.orderNumber"
                            class="mb-4 pane-primary p-2 rounded"
                        />

                        <ShopOrderItem
                            v-for="item in data.order.items.data"
                            :key="item.id"
                            class="pane-secondary rounded-lg mb-4"
                            :item="item"
                            :selected="Boolean(selectedItems[item.id])"
                            @update:selected="selectedItems[item.id] = $event"
                        />
                    </div>
                    <div class="mt-2 text-end">
                        <span class="label-primary font-medium"
                            >Shipping method:</span
                        >
                        {{ data.order.snapshot?.shippingMethod.title }}
                        {{ data.order.snapshot?.shippingMethod.description }}
                    </div>
                    <dl
                        class="mt-4 grid w-fit ml-auto grid-cols-[1fr,auto] gap-x-4 items-center text-right"
                    >
                        <dt>Total:</dt>
                        <dd>
                            <LabelsMoney :value="data.order.itemTotal" />
                        </dd>
                        <dt>Shipping:</dt>
                        <dd>
                            <LabelsMoney :value="data.order.shippingTotal" />
                        </dd>
                        <dt>GST:</dt>
                        <dd>
                            <LabelsMoney :value="data.order.taxTotal" />
                        </dd>
                        <dt class="font-semibold text-xl label-primary">
                            Grand Total:
                        </dt>
                        <dd class="font-semibold text-xl label-primary">
                            <LabelsMoney :value="data.order.grandTotal" />
                        </dd>
                    </dl>
                </div>
                <DialogsOrderRefundRequest
                    v-model="refundModalOpen"
                    :order-number="orderNumber"
                    :items="
                        data.order.items.data.filter((i) => selectedItems[i.id])
                    "
                />
            </template>
            <template v-else>
                <div v-if="error" class="text-error-500">
                    {{ error.message }}
                </div>
                <div v-else>
                    <div>Loading...</div>
                </div>
            </template>
        </div>
    </div>
</template>
