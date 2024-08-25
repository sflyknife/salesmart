<script setup lang="ts">
    import type { CartItemWithProductType } from '~/types/shoppingCart'
    import { useProductsQuery } from '~~/graphql/queries/products.hook'

    const shoppingCartStore = useShoppingCartStore()
    const { data, fetching, pause, resume } = useProductsQuery({
        variables: {
            page: 1,
            first: computed(() => shoppingCartStore.items.length),
            input: computed(() => ({
                slugs: shoppingCartStore.items.map((item) => item.slug),
            })),
        },
        pause: !shoppingCartStore.items.length,
    })

    const conbimedCartItems = computed<CartItemWithProductType[]>(() => {
        return (
            (data.value?.products.data
                .map((product) => {
                    const cartItem = shoppingCartStore.items.find(
                        (item) => item.slug === product.slug,
                    )
                    if (!cartItem) return null
                    return {
                        product,
                        ...cartItem,
                    }
                })
                .filter(Boolean) as CartItemWithProductType[]) || []
        )
    })
    const onItemUpdate = (item: CartItemWithProductType) => {
        console.log('onItemUpdate', item)
        shoppingCartStore.items = shoppingCartStore.items.map((cartItem) =>
            cartItem.slug === item.slug
                ? item
                : {
                      ...item,
                      quantity: cartItem.quantity,
                  },
        )
    }
    const onItemRemove = (slug: string) => {
        shoppingCartStore.items = shoppingCartStore.items.filter(
            (item) => item.slug !== slug,
        )
    }

    const summary = computed(() => {
        const total = conbimedCartItems.value.reduce(
            (acc, item) =>
                acc +
                (item.product.onSale && item.product.salePrice
                    ? item.product.salePrice
                    : item.product.price) *
                    item.quantity,
            0,
        )
        const gst = total * 0.15
        const shipping = shoppingCartStore.shippingMethod?.price || 0
        return {
            total,
            gst,
            shipping,
            grandTotal: total + gst + shipping,
        }
    })

    watch(
        () => shoppingCartStore.items,
        (items) => {
            if (items.length) {
                resume()
            } else {
                pause()
            }
        },
    )
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto">
            <LayoutPageTitle>Shopping Cart</LayoutPageTitle>
            <h3 class="label-primary font-medium text-xl my-4">Cart Items</h3>
            <div class="grid grid-cols-[2fr,1fr] gap-8">
                <div>
                    <ShopCartItem
                        v-for="item in conbimedCartItems"
                        :key="item.slug"
                        :item="item"
                        :model-value="item"
                        class="mb-4 pane-secondary rounded-lg"
                        @update:model-value="onItemUpdate"
                        @remove="onItemRemove(item.slug)"
                    />
                    <template v-if="fetching">
                        <LayoutGridSkeleton
                            :cols="4"
                            :rows="3"
                            class="grid grid-cols-[7rem,1fr,7rem,2rem] h-10"
                        />
                    </template>
                    <h3 class="label-primary font-medium text-xl my-4">
                        Shipping Method
                    </h3>
                    <ShopCartShipping />
                    <h3 class="label-primary font-medium text-xl my-4">
                        Contact Information
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-field gap-4">
                            <label for="contact-name" class="label-primary">
                                Name
                            </label>
                            <ControlsInput
                                id="contact-name"
                                v-model="shoppingCartStore.contact.name"
                                class="rounded"
                            />
                            <label for="contact-phone" class="label-primary">
                                Phone
                            </label>
                            <ControlsInput
                                id="contact-phone"
                                v-model="shoppingCartStore.contact.phone"
                                class="rounded"
                            />
                        </div>
                        <div>
                            <div class="form-field">
                                <label
                                    for="contact-email"
                                    class="label-primary"
                                >
                                    Email
                                </label>
                                <ControlsInput
                                    id="contact-email"
                                    v-model="shoppingCartStore.contact.email"
                                    class="rounded"
                                />
                            </div>
                        </div>
                    </div>

                    <ShopCartAddress />
                </div>
                <div
                    class="box-primary border rounded justify-self-end p-4 w-full h-fit"
                >
                    <h2 class="font-medium text-2xl label-primary mb-4">
                        Cart summary
                    </h2>
                    <dl
                        class="grid grid-cols-2 justify-between items-center w-full [&>dd]:text-right"
                    >
                        <dt>Item total:</dt>
                        <dd>
                            <LabelsMoney :value="summary.total" />
                        </dd>
                        <template v-if="summary.shipping">
                            <dt>Shipping:</dt>
                            <dd>
                                <LabelsMoney :value="summary.shipping" />
                            </dd>
                        </template>
                        <dt class="text-sm">GST (included)</dt>
                        <dd>
                            <LabelsMoney class="text-sm" :value="summary.gst" />
                        </dd>
                        <dt class="font-medium label-primary text-xl">
                            Total:
                        </dt>
                        <dd class="font-medium label-primary text-xl">
                            <LabelsMoney :value="summary.grandTotal" />
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="text-end my-8">
                <ButtonsBase variant="primary" @click="navigateTo('/checkout')">
                    Proceed to checkout
                </ButtonsBase>
            </div>
        </div>
    </div>
</template>
