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

    const processDue = computed(() => {
        const order = data.value?.order
        if (!order || order.status !== 'pending') return false
        const threshold = 48 // hours
        const deadline = dayjs(order.createdAt).add(threshold, 'hour')
        return (
            dayjs().isAfter(deadline) &&
            !(
                [0, 6].includes(dayjs(deadline).day()) &&
                [0, 6].includes(dayjs().day()) &&
                dayjs().diff(order.createdAt, 'days') > 5
            )
        )
    })

    const refundable = computed(() => {
        return data.value?.order?.status === 'delivered'
    })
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

                    <ShopOrderTimeline
                        :status="data.order.status as OrderStatusType"
                        class="w-fit"
                    />
                    <p v-if="data.order.status === 'dispatched'" class="mt-2">
                        Order dispatched, your package is with NZPost, your
                        trakcing number is
                        <a href="#" class="link-primary">#CT123321NZ</a>
                    </p>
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
                                    </p>
                                    <p
                                        v-if="data.order.status === 'pending'"
                                        class="text-xs"
                                    >
                                        You can cancel this order if it has not
                                        been processed with 2 business days.
                                    </p>
                                </div>
                                <span>
                                    <ButtonsBase
                                        v-if="processDue"
                                        size="sm"
                                        variant="warning"
                                    >
                                        Cancel Order
                                    </ButtonsBase>
                                </span>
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
                    <div>
                        <h3 class="label-primary font-medium text-xl my-4">
                            Order Items
                        </h3>
                        <ShopOrderItem
                            v-for="item in data.order.items.data"
                            :key="item.id"
                            :selectable="refundable"
                            class="pane-secondary rounded-lg mb-4"
                            :item="item"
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
