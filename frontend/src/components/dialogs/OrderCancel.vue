<script setup lang="ts">
    import { useOrderCancelMutation } from '~~/graphql/mutations/order-cancel.hook'

    const props = defineProps<{
        orderNumber: string
        isAdmin?: boolean
    }>()
    const messageStore = useMessageStore()
    const { executeMutation, fetching } = useOrderCancelMutation()
    const reason = ref('')

    const open = defineModel<boolean>()

    const onSubmit = async () => {
        const results = await executeMutation({
            orderNumber: props.orderNumber,
            input: {
                reason: reason.value,
            },
        })
        messageStore.fireGraphQLResult(
            results,
            `Order cancelled, ${
                props.isAdmin ? 'the customer' : 'you'
            } will receive a refund in 3-5 business days.`,
        )
        if (results.data?.orderCancel) {
            open.value = false
        }
    }
</script>
<template>
    <OverlaysDialog v-model="open" title="Cancel Order">
        <form
            id="order-cancel-form"
            class="max-w-96"
            @submit.prevent="onSubmit"
        >
            <p class="mb-4">
                Are you sure you want to cancel this order? The payment will be
                refunded to {{ isAdmin ? "the customer's" : 'your' }}
                original payment method.
            </p>
            <ControlsTextarea
                v-model="reason"
                placeholder="Reason for cancellation"
                class="rounded block w-full mb-4"
                rows="4"
                required
            />
        </form>
        <template #buttons="{ close }">
            <ButtonsBase class="mr-2" variant="secondary" @click="close">
                No
            </ButtonsBase>
            <ButtonsBase
                variant="warning"
                :loading="fetching"
                type="submit"
                form="order-cancel-form"
            >
                Yes Cancel this Order
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
