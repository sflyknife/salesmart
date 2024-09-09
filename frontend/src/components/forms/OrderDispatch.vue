<script setup lang="ts">
    import { mdiTruckFast } from '@mdi/js'
    import { useAdminOrderDispatchMutation } from '~~/graphql/mutations/admin/order-dispatch.hook'
    import type { OrderDispatchInput } from '~~/graphql/types'
    const props = defineProps<{
        orderNumber: string
    }>()
    const courier = ref('nzpost')
    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()
    const { executeMutation } = useAdminOrderDispatchMutation()

    const onSubmit = (e: Event) => {
        e.preventDefault()
        const form = e.target as HTMLFormElement
        const formData = new FormData(form)
        const trackingNumber = formData.get('tracking-number') as string
        const trackingUrl = (formData.get('tracking-url') ?? null) as
            | string
            | null

        confirmationStore.openConfirmation({
            title: 'Dispatch Order',
            content: 'Are you sure you want to dispatch this order?',
            callback: async (close) => {
                confirmationStore.busy = true
                const input: OrderDispatchInput = {
                    courier: courier.value,
                    trackingNumber,
                }
                if (courier.value === 'custom' && trackingUrl) {
                    input.trackingUrl = trackingUrl
                }
                const results = await executeMutation({
                    orderNumber: props.orderNumber,
                    input,
                }).finally(() => {
                    confirmationStore.busy = false
                })
                messageStore.fireGraphQLResult(
                    results,
                    'Order dispatched successfully.',
                )
                if (results.data?.adminOrderDispatch) {
                    close()
                }
            },
        })
    }
</script>
<template>
    <form
        class="flex items-center"
        name="dispatch-form"
        @submit.prevent="onSubmit"
    >
        <label for="courier" class="mr-2">Shipping provider: </label>
        <ControlsSelect
            id="courier"
            v-model="courier"
            name="courier"
            class="rounded mr-2"
        >
            <option value="nzpost">NZ Post</option>
            <option value="dhl">DHL</option>
            <option value="fedex">FedEx</option>
            <option value="custom">Custom</option>
        </ControlsSelect>
        <label for="tracking-number" class="mr-2">Tracking Number:</label>
        <ControlsInput
            id="tracking-number"
            name="tracking-number"
            placeholder="Tracking Number"
            class="rounded"
            required
        />
        <template v-if="courier === 'custom'">
            <label for="tracking-url" class="mr-2">Tracking URL:</label>
            <ControlsInput
                id="tracking-url"
                name="tracking-url"
                placeholder="Tracking URL"
                class="rounded"
                required
                type="url"
            />
        </template>
        <ButtonsBase
            type="submit"
            class="button-primary justify-self-end ml-auto"
        >
            <SvgIcon :icon="mdiTruckFast" class="inline-block" />
            Dispatch
        </ButtonsBase>
    </form>
</template>
