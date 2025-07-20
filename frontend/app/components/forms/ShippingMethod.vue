<script setup lang="ts">
    import type { ShippingMethodDataType } from '~/types/shippingMethod'

    const props = defineProps<{
        shippingMethod?: ShippingMethodDataType | null
    }>()

    const initialData: ShippingMethodDataType = {
        title: '',
        description: '',
        price: 0,
    }
    const data = ref<ShippingMethodDataType>(initialData)

    const emit = defineEmits<{
        submit: [ShippingMethodDataType]
    }>()
    watch(
        () => props.shippingMethod,
        (shippingMethod) => {
            if (shippingMethod) {
                data.value = {
                    title: shippingMethod.title,
                    description: shippingMethod.description,
                    price: shippingMethod.price,
                    maxDistance: shippingMethod.maxDistance ?? undefined,
                    maxWeight: shippingMethod.maxWeight ?? undefined,
                    minTotal: shippingMethod.minTotal ?? undefined,
                }
            }
        },
        {
            immediate: true,
        },
    )
    const onSubmit = (e: Event) => {
        console.log('submit', e)
        const form = e.target as HTMLFormElement
        if (!form.checkValidity()) {
            form.reportValidity()
            return
        }
        emit('submit', data.value)
    }
</script>
<template>
    <form class="grid grid-cols-2 gap-4 items-start" @submit.prevent="onSubmit">
        <p class="col-span-2 text-wrap max-w-[800px] mb-2 text-sm">
            Define a shipping method for your store. The max distance is the
            maximum distance in kilometers that the shipping method will cover.
            The max weight in grams is the max allowed weight for using this
            shipping method. The min total is the minimum order total amount for
            this method to be available.
            <br />
            Leave the max distance, max weight, and min total empty if not
            applicable.
        </p>
        <div class="form-field gap-2">
            <label class="label-primary" for="title">Title*</label>
            <ControlsInput
                id="title"
                v-model="data.title"
                class="rounded"
                name="title"
                required
            />
            <label class="label-primary" for="description">Description*</label>
            <ControlsTextarea
                id="description"
                v-model="data.description"
                class="rounded h-36"
                name="description"
                required
            />
        </div>
        <div class="form-field gap-2">
            <label class="label-primary" for="price">Price*</label>
            <ControlsMoneyInput
                id="price"
                v-model="data.price"
                class="rounded"
                name="price"
                required
            />
            <label class="label-primary" for="max-distance"
                >Max Distance:</label
            >
            <ControlsInput
                id="max-distance"
                v-model="data.maxDistance"
                class="rounded"
                name="maxDistance"
                type="number"
                placeholder="Max distance in km"
            />
            <label class="label-primary" for="max-weight">Max Weight:</label>
            <ControlsInput
                id="max-weight"
                v-model="data.maxWeight"
                class="rounded"
                name="maxWeight"
                type="number"
                placeholder="Max weight in grams"
            />

            <label class="label-primary" for="min-total">Min Total:</label>
            <ControlsMoneyInput
                id="min-total"
                v-model="data.minTotal"
                class="rounded"
                name="minTotal"
                placeholder="Minimum total"
            />
        </div>
    </form>
</template>
