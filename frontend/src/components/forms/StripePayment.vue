<script setup lang="ts">
    import {
        type StripeElements,
        loadStripe,
        type Appearance,
        type Stripe,
        type StripeCardElement,
    } from '@stripe/stripe-js'
    const props = defineProps<{
        clientSecret: string
    }>()

    const divRef = ref<HTMLDivElement | null>(null)
    const config = useRuntimeConfig()
    const themeStore = useThemeStore()
    const stripeRef = ref<Stripe | null>(null)
    const elementsRef = ref<StripeElements | null>(null)
    const paymentElementRef = ref<StripeCardElement | null>(null)

    onMounted(async () => {
        const stripe = await loadStripe(config.public.STRIPE_PUBLIC_KEY)
        stripeRef.value = stripe
        if (!divRef.value || !stripe) return
        const appearance: Appearance = {
            theme: themeStore.isDarkModeOn ? 'night' : 'flat',
            // theme: 'flat',
            variables: {
                colorPrimary: themeStore.colors.primary,
                colorText: themeStore.colors.textPrimary,
                colorBackground: themeStore.colors.backgroundPrimary,
                colorDanger: themeStore.colors.textError,
            },
        }
        const elements = stripe.elements({
            appearance,
            clientSecret: props.clientSecret,
        })
        elementsRef.value = elements
        const paymentElement = elements.create('card', {
            hidePostalCode: true,
            style: {
                base: {
                    color: themeStore.colors.textPrimary,
                    padding: '4px 8px',
                    fontSize: '16px',
                    iconColor: themeStore.colors.textPrimary,
                    '::placeholder': {
                        color: themeStore.colors.textPrimary,
                    },
                },
                invalid: {
                    color: themeStore.colors.textError,
                },
            },
            // fields: {
            //     billingDetails: {
            //         address: {
            //             country: 'never',
            //         },
            //     },
            // },
        })
        paymentElement.mount(divRef.value)
        paymentElementRef.value = paymentElement
    })

    onBeforeUnmount(() => {
        if (paymentElementRef.value) {
            paymentElementRef.value.destroy()
        }
    })

    defineExpose({
        collect: () => {
            const stripe = stripeRef.value
            const elements = elementsRef.value
            const paymentElement = paymentElementRef.value
            if (!stripe || !elements || !paymentElement)
                return Promise.reject(null)
            elements.submit()
            return stripe.createToken(paymentElement)
        },
    })
</script>
<template>
    <div ref="divRef" class="py-2 px-3 input-primary rounded"></div>
</template>
