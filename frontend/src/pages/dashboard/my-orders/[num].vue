<script setup lang="ts">
    import dayjs from 'dayjs'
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
        if (data.value?.order?.status !== 'pending') return false
        const threshold = 48 // hours
        const deadline = dayjs(data.value?.order?.createdAt).add(
            threshold,
            'hour',
        )
        return (
            dayjs().isAfter(deadline) &&
            ![0, 1].includes(dayjs().day()) &&
            dayjs().diff(deadline, 'hour') < 7
        )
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
                    <div
                        class="grid grid-cols-2 pane-secondary p-4 rounded-lg mt-4"
                    >
                        <div class="col-span-2">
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
                                        if="data.order.status === 'pending'"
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
                            selectable
                            class="pane-secondary rounded-lg mb-4"
                            :item="item"
                        />
                    </div>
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
