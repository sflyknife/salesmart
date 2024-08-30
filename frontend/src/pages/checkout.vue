<script setup lang="ts">
    import type { TokenResult } from '@stripe/stripe-js'
    import { useCheckoutMutation } from '~~/graphql/mutations/checkout.hook'
    import { usePaymentIntentCreateMutation } from '~~/graphql/mutations/payment-intent-create.hook'

    const {
        executeMutation,
        fetching: creatingIntent,
        data,
    } = usePaymentIntentCreateMutation()

    const { executeMutation: executeCheckout } = useCheckoutMutation()

    const { summary, fetching: fetchingCart, fullfilled } = useCartSummary()
    const shoppingCartStore = useShoppingCartStore()
    const userStore = useUserStore()
    const messageStore = useMessageStore()
    const paymentFormRef = ref<{
        collect: () => Promise<TokenResult | null>
    }>()
    const processing = ref(false)

    const processOrder = () => {
        processing.value = true
        if (!paymentFormRef.value) {
            processing.value = false
            return
        }
        paymentFormRef.value
            ?.collect()
            .then((result) => {
                if (result?.token) {
                    const token = result.token.id
                    executeCheckout({
                        input: {
                            email: shoppingCartStore.contact.email,
                            name: shoppingCartStore.contact.name,
                            shippingAddress: shoppingCartStore.shippingAddress,
                            billingAddress: shoppingCartStore.billingAddress,
                            intentId: data.value?.paymentIntentCreate?.id ?? '',
                            items: shoppingCartStore.items.map((item) => ({
                                slug: item.slug,
                                quantity: item.quantity,
                            })),
                            phone: shoppingCartStore.contact.phone,
                            token,
                            shippingMethod:
                                shoppingCartStore.shippingMethod?.id ?? 0,
                        },
                    })
                        .then((resp) => {
                            if (resp.data?.checkout.orderNumber) {
                                messageStore.fireGraphQLResult(
                                    resp,
                                    'Order placed',
                                )
                                userStore.refreshUser()
                                navigateTo(
                                    '/order/' + resp.data.checkout.orderNumber,
                                )
                            }
                        })
                        .finally(() => {
                            processing.value = false
                        })
                } else {
                    messageStore.fireToastMessage({
                        message:
                            result?.error?.message ||
                            'Payment failed, please try again',
                        type: 'error',
                    })
                    processing.value = false
                }
            })
            .catch((error) => {
                messageStore.fireToastMessage({
                    message:
                        error.message || 'Payment failed, please try again',
                    type: 'error',
                })
                processing.value = false
            })
    }
    const billingAddress = computed(() => {
        return (
            shoppingCartStore.billingAddress ||
            userStore.user?.profile.billingAddress
        )
    })

    watch(
        summary,
        () => {
            if (!fullfilled.value) {
                navigateTo('/shopping-cart')
                return
            }
            if (summary.value.total > 0) {
                executeMutation({
                    input: {
                        amount: summary.value.grandTotal,
                    },
                })
            }
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <div class="pane h-full">
        <div class="container mx-auto">
            <LayoutPageTitle>Checkout</LayoutPageTitle>
            <div class="grid grid-cols-[2fr,1fr] gap-8 h-full">
                <div class="h-full flex flex-col">
                    <div v-if="fetchingCart">Preparing your order...</div>
                    <div
                        v-if="billingAddress"
                        class="pane-secondary rounded-lg p-4 mb-8"
                    >
                        <h3 class="text-lg label-primary font-medium mb-4">
                            Billing Address
                        </h3>
                        <div>
                            <dl class="form-field max-w-96">
                                <dt class="label-primary">Name</dt>
                                <dd>{{ shoppingCartStore.contact.name }}</dd>
                                <dt class="label-primary">Phone</dt>
                                <dd>{{ shoppingCartStore.contact.phone }}</dd>
                                <dt class="label-primary">Email</dt>
                                <dd>{{ shoppingCartStore.contact.email }}</dd>
                                <dt class="label-primary self-start">
                                    Address
                                </dt>
                                <dd>
                                    <LayoutAddress :address="billingAddress" />
                                </dd>
                            </dl>
                        </div>
                    </div>
                    <div class="rounded-lg p-4 pane-secondary">
                        <div v-if="creatingIntent">
                            Connecting to payment provider...
                        </div>
                        <div v-else class="mb-4">
                            You are almost done! Your payment is secured by
                            <IconsStripe class="w-auto h-10 inline-block" />
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="grow">
                                <FormsStripePayment
                                    v-if="data?.paymentIntentCreate"
                                    ref="paymentFormRef"
                                    :client-secret="
                                        data.paymentIntentCreate.clientSecret
                                    "
                                />
                            </div>
                            <div
                                class="grid grid-cols-5 [&>svg]:w-12 [&>svg]:h-auto [&>svg]:block gap-1 items-center pl-4 w-fit"
                            >
                                <IconsAmex />
                                <IconsMastercard />
                                <IconsJcb />
                                <IconsUnionPay />
                                <IconsVisa />
                            </div>
                        </div>
                    </div>
                    <div class="py-4">
                        <div class="mb-4">Plase do NOT refresh this page.</div>
                    </div>
                    <div class="mt-4 pb-4">
                        <ControlsCheckbox class="align-middle leading-tight" />
                        By placing your order, you agree to our
                        <a class="link-primary underline" href="#"
                            >Terms of Service</a
                        >.
                        <div class="mt-4">
                            <ButtonsBase
                                :loading="processing"
                                @click="processOrder"
                            >
                                Place Order
                            </ButtonsBase>
                            <NuxtLink
                                to="/shopping-cart"
                                class="hover:underline ml-2"
                                >Return to Cart</NuxtLink
                            >
                        </div>
                    </div>
                </div>
                <ShopCartSummary
                    class="pane-secondary rounded-lg"
                    :summary="summary"
                />
            </div>
        </div>
    </div>
</template>
