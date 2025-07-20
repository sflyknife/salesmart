<script setup lang="ts">
    import type { CartItemWithProductType } from '~/types/shoppingCart'

    const shoppingCartStore = useShoppingCartStore()
    const messageStore = useMessageStore()
    const { conbimedCartItems, summary, fetching, validate } = useCartSummary()
    const addressRef = ref<{ collect: () => void }>()

    const onItemUpdate = (updates: CartItemWithProductType) => {
        const newItems = shoppingCartStore.items.map((item) =>
            item.slug === updates.slug
                ? {
                      ...item,
                      quantity: updates.quantity,
                  }
                : item,
        )
        shoppingCartStore.items = newItems
    }
    const onItemRemove = (slug: string) => {
        shoppingCartStore.items = shoppingCartStore.items.filter(
            (item) => item.slug !== slug,
        )
    }
    const onCheckout = () => {
        addressRef.value?.collect()
        const error = validate()

        if (error) {
            messageStore.fireToastMessage({
                message: error,
                type: 'error',
            })
            return
        }
        navigateTo('/checkout')
    }
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto">
            <LayoutPageTitle>Shopping Cart</LayoutPageTitle>
            <template v-if="conbimedCartItems.length === 0">
                <div class="text-center my-8">
                    <p class="text-3xl my-16">No items in cart</p>
                    <ButtonsBase @click="navigateTo('/products')">
                        Continue Shopping
                    </ButtonsBase>
                </div>
            </template>
            <template v-else>
                <h3 class="label-primary font-medium text-xl my-4">
                    Cart Items
                </h3>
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
                                <label
                                    for="contact-phone"
                                    class="label-primary"
                                >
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
                                        v-model="
                                            shoppingCartStore.contact.email
                                        "
                                        class="rounded"
                                    />
                                </div>
                            </div>
                        </div>

                        <ShopCartAddress ref="addressRef" />
                    </div>
                    <ShopCartSummary :summary="summary" />
                </div>
                <div class="text-end my-8">
                    <ButtonsBase variant="primary" @click="onCheckout">
                        Proceed to checkout
                    </ButtonsBase>
                </div>
            </template>
        </div>
    </div>
</template>
