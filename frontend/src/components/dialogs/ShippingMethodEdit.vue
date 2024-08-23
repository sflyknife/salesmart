<script setup lang="ts">
    import type { ShippingMethodDataType } from '~/types/shippingMethod'

    defineProps<{
        shippingMethod?: ShippingMethodDataType | null
    }>()
</script>
<template>
    <OverlaysDialog
        :title="shippingMethod ? 'Edit Shipping Method' : 'New Shipping Method'"
    >
        <FormsShippingMethod :shipping-method="shippingMethod" />
        <template #buttons="{ close }">
            <ButtonsBase variant="secondary" class="mr-2" @click="close()">
                Cancel
            </ButtonsBase>
            <ButtonsBase
                type="submit"
                form="shipping-method-form"
                class="btn-primary"
            >
                {{ shippingMethod ? 'Update' : 'Create' }}
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
