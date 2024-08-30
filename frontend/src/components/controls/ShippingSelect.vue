<script setup lang="ts">
    import { useShippingMethodsQuery } from '~~/graphql/queries/shipping-methods.hook'
    const props = defineProps<{
        preselect?: boolean
    }>()
    const { data } = useShippingMethodsQuery({
        variables: {
            first: 10,
            page: 1,
        },
        requestPolicy: 'cache-and-network',
    })
    const options = computed(() => {
        return data.value?.shippingMethods.data.map((method) => ({
            value: method.id,
            text: `${method.title} - ${formatCurrency(method.price)}`,
        }))
    })
    const selected = defineModel<number | null>()
    watch(
        options,
        (options) => {
            if (props.preselect && options) {
                selected.value = options[0].value ?? null
            }
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <ControlsSelect
        :model-value="selected?.toString() ?? undefined"
        class="w-full"
        @update:model-value="selected = Number($event)"
    >
        <option
            v-for="method in options"
            :key="method.value"
            :value="method.value"
        >
            {{ method.text }}
        </option>
    </ControlsSelect>
</template>
