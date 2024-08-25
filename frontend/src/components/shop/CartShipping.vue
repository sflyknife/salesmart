<script setup lang="ts">
    import { useShippingMethodsQuery } from '~~/graphql/queries/shipping-methods.hook'

    const selected = ref<number | null>(null)
    const { data } = useShippingMethodsQuery({
        variables: {
            first: 10,
            page: 1,
        },
    })
    const selectedMethod = computed(() => {
        if (!data.value) return null
        return data.value.shippingMethods?.data.find(
            (method) => method.id === selected.value,
        )
    })
</script>
<template>
    <div class="form-field">
        <label for="shipping-method" class="label-primary">
            Shipping method
        </label>
        <ControlsShippingSelect
            id="shipping-method"
            v-model="selected"
            class="rounded"
            preselect
        />
        <div v-if="selectedMethod" class="col-start-2 mt-2">
            {{ selectedMethod.description }}
        </div>
    </div>
</template>
