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
            <div class="grid grid-cols-[2fr,1fr] gap-8">
                <div>
                    <ShopCartItem
                        v-for="item in conbimedCartItems"
                        :key="item.slug"
                        :item="item"
                        :model-value="item"
                        class="mb-4"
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
                    <ShopCartShipping />
                </div>
                <div
                    class="box-primary border rounded justify-self-end p-4 w-full h-fit"
                >
                    <h2 class="font-medium text-2xl label-primary mb-4">
                        Cart summary
                    </h2>
                    <dl
                        class="grid grid-cols-2 justify-between items-center w-full [&>dt]:font-medium [&>dd]:text-right"
                    >
                        <dt>Item total:</dt>
                        <dd>
                            <LabelsMoney
                                :value="
                                    conbimedCartItems.reduce(
                                        (acc, item) =>
                                            acc +
                                            (item.product.onSale &&
                                            item.product.salePrice
                                                ? item.product.salePrice
                                                : item.product.price) *
                                                item.quantity,
                                        0,
                                    )
                                "
                            />
                        </dd>
                        <dt>Shipping total:</dt>
                        <dd>
                            <LabelsMoney :value="500" />
                        </dd>
                        <dt>GST (included)</dt>
                        <dd>
                            <LabelsMoney
                                :value="
                                    conbimedCartItems.reduce(
                                        (acc, item) =>
                                            acc +
                                            (item.product.onSale &&
                                            item.product.salePrice
                                                ? item.product.salePrice
                                                : item.product.price) *
                                                item.quantity,
                                        0,
                                    ) * 0.15
                                "
                            />
                        </dd>
                        <dt>Total:</dt>
                        <dd>
                            <LabelsMoney
                                :value="
                                    conbimedCartItems.reduce(
                                        (acc, item) =>
                                            acc +
                                            (item.product.onSale &&
                                            item.product.salePrice
                                                ? item.product.salePrice
                                                : item.product.price) *
                                                item.quantity,
                                        0,
                                    ) +
                                    500 +
                                    conbimedCartItems.reduce(
                                        (acc, item) =>
                                            acc +
                                            (item.product.onSale &&
                                            item.product.salePrice
                                                ? item.product.salePrice
                                                : item.product.price) *
                                                item.quantity,
                                        0,
                                    ) *
                                        0.15
                                "
                            />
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
