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
    const shoppingCartStore = useShoppingCartStore()
    shoppingCartStore.reset()
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto h-full">
            <LayoutPageTitle>Order Placed.</LayoutPageTitle>
            <template v-if="data?.order">
                <div class="grid grid-cols-[2fr,1fr] gap-8">
                    <div>
                        <h2>
                            Congratulations! Your order has been placed
                            successfully.
                        </h2>
                        <p>
                            Your order number is
                            <strong>{{ data.order.orderNumber }}</strong>
                        </p>
                        <div
                            class="grid grid-cols-2 pane-secondary p-4 rounded-lg mt-4"
                        >
                            <div>
                                <h3
                                    class="label-primary font-medium text-xl mb-4"
                                >
                                    Shipping Address
                                </h3>
                                <LayoutAddress
                                    :address="data.order.shippingAddress"
                                />
                            </div>
                            <div>
                                <h3
                                    class="label-primary font-medium text-xl mb-4"
                                >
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
                    <ShopCartSummary
                        class="pane-secondary rounded-lg mb-4"
                        :summary="{
                            total: data.order.itemTotal,
                            shipping: data.order.shippingTotal,
                            gst: data.order.taxTotal,
                            grandTotal: data.order.grandTotal,
                        }"
                    />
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
