<script setup lang="ts">
    import { useShippingMethodsQuery } from '~~/graphql/queries/shipping-methods.hook'

    const shoppingCartStore = useShoppingCartStore()
    const { data } = useShippingMethodsQuery({
        variables: {
            first: 10,
            page: 1,
        },
    })
    const onSelect = (id: number | null | undefined) => {
        shoppingCartStore.shippingMethod =
            data.value?.shippingMethods?.data.find(
                (method) => method.id === id,
            ) ?? null
    }
</script>
<template>
    <div class="form-field">
        <label for="shipping-method" class="label-primary">
            Shipping method
        </label>
        <ControlsShippingSelect
            id="shipping-method"
            :model-value="shoppingCartStore.shippingMethod?.id"
            class="rounded"
            preselect
            @update:model-value="onSelect"
        />
        <div v-if="shoppingCartStore.shippingMethod" class="col-start-2 mt-2">
            {{ shoppingCartStore.shippingMethod.description }}
        </div>
    </div>
</template>
