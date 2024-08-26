<script setup lang="ts">
    import type { AddressType } from '~/types/address'

    const userStore = useUserStore()
    const shoppingCartStore = useShoppingCartStore()
    const shippingAddressRef = ref<{ getFormData: () => AddressType }>()
    const billingAddressRef = ref<{ getFormData: () => AddressType }>()
    const emtpyAddress: AddressType = {
        title: '',
        address1: '',
        suburb: '',
        city: '',
        region: '',
        postcode: '',
    }
    if (!userStore.user?.profile.shippingAddress) {
        shoppingCartStore.shippingAddress = {
            ...emtpyAddress,
        }
    }
    if (!userStore.user?.profile.billingAddress) {
        shoppingCartStore.billingAddress = {
            ...emtpyAddress,
        }
    }
    defineExpose({
        collect: () => {
            const shippingAddress = shippingAddressRef.value?.getFormData()
            if (shippingAddress) {
                shoppingCartStore.shippingAddress = shippingAddress
            }
            const billingAddress = billingAddressRef.value?.getFormData()
            if (billingAddress) {
                shoppingCartStore.billingAddress = billingAddress
            }
        },
    })
</script>
<template>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <h3 class="label-primary font-medium text-xl my-4">
                Shipping Address
            </h3>
            <FormsAddress
                v-if="shoppingCartStore.shippingAddress"
                ref="shippingAddressRef"
                name="shipping"
                :address="userStore.user!.profile!.shippingAddress"
            />
            <div v-else>
                <LayoutAddress
                    :address="userStore.user!.profile.shippingAddress!"
                />
            </div>
        </div>
        <div>
            <h3 class="label-primary font-medium text-xl my-4">
                Billing Address
            </h3>
            <FormsAddress
                v-if="shoppingCartStore.billingAddress"
                ref="billingAddressRef"
                name="billing"
                :address="userStore.user!.profile!.billingAddress"
            />
            <div v-else>
                <LayoutAddress
                    :address="userStore.user!.profile.billingAddress!"
                />
            </div>
        </div>
    </div>
</template>
