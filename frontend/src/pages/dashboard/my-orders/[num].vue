<script setup lang="ts">
    import { useOrderQuery } from '~~/graphql/queries/order.hook'

    const route = useRoute()
    const orderNumber = route.params.num as string
    const { data, error } = useOrderQuery({
        variables: {
            orderNumber: orderNumber,
        },
        requestPolicy: 'cache-and-network',
    })
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto h-full">
            <template v-if="data?.order">
                <div>
                    <AdminDashboardTitle
                        >Order #{{ orderNumber }}</AdminDashboardTitle
                    >
                    <div
                        class="grid grid-cols-2 pane-secondary p-4 rounded-lg mt-4"
                    >
                        <div>
                            <h3 class="label-primary font-medium text-xl mb-4">
                                Shipping Address
                            </h3>
                            <LayoutAddress
                                :address="data.order.shippingAddress"
                            />
                        </div>
                        <div>
                            <h3 class="label-primary font-medium text-xl my-4">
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
