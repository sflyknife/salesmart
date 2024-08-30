<script setup lang="ts">
    import type { OperationResult } from '@urql/vue'
    import type { ShippingMethodDataType } from '~/types/shippingMethod'
    import { useAdminShippingMethodCreateMutation } from '~~/graphql/mutations/admin/shipping-method-create.hook'
    import { useAdminShippingMethodUpdateMutation } from '~~/graphql/mutations/admin/shipping-method-update.hook'

    const props = defineProps<{
        shippingMethod?: (ShippingMethodDataType & { id: number }) | null
    }>()

    const { executeMutation: createShippingMethod, fetching: creating } =
        useAdminShippingMethodCreateMutation()
    const { executeMutation: updateShippingMethod, fetching: updating } =
        useAdminShippingMethodUpdateMutation()

    const messageStore = useMessageStore()
    const open = defineModel<boolean>()

    const onSubmit = async (data: ShippingMethodDataType) => {
        let resp: OperationResult
        if (props.shippingMethod) {
            resp = await updateShippingMethod({
                id: props.shippingMethod.id,
                input: {
                    title: data.title,
                    price: data.price,
                    description: data.description,
                    minTotal: data.minTotal,
                    maxDistance: data.maxDistance,
                    maxWeight: data.maxWeight,
                },
            })
        } else {
            resp = await createShippingMethod({
                input: {
                    title: data.title,
                    price: data.price,
                    description: data.description,
                    minTotal: data.minTotal,
                    maxDistance: data.maxDistance,
                    maxWeight: data.maxWeight,
                },
            })
        }

        messageStore.fireGraphQLResult(
            resp,
            props.shippingMethod?.id
                ? 'Shipping method updated'
                : 'Shipping method created',
        )
        if (!resp.error) {
            open.value = false
        }
    }
</script>
<template>
    <OverlaysDialog
        v-model="open"
        :title="shippingMethod ? 'Edit Shipping Method' : 'New Shipping Method'"
    >
        <FormsShippingMethod
            id="shipping-method-form"
            :shipping-method="shippingMethod"
            @submit="onSubmit"
        />
        <template #buttons="{ close }">
            <ButtonsBase variant="secondary" class="mr-2" @click="close()">
                Cancel
            </ButtonsBase>
            <ButtonsBase
                type="submit"
                form="shipping-method-form"
                class="btn-primary"
                :loading="creating || updating"
            >
                {{ shippingMethod ? 'Update' : 'Create' }}
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
