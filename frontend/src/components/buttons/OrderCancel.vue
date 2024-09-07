<script setup lang="ts">
    import { useOrderCancelMutation } from '~~/graphql/mutations/order-cancel.hook'

    const props = defineProps<{
        orderNumber: string
    }>()
    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()
    const { executeMutation, fetching } = useOrderCancelMutation()

    const onCancelClick = () => {
        confirmationStore.openConfirmation({
            title: 'Cancel Order',
            content:
                'Are you sure you want to cancel this order? The payment will be refunded to your original payment method.',
            actionText: 'Yes, cancel order',
            variant: 'warning',
            callback: async (close) => {
                confirmationStore.busy = true
                const results = await executeMutation({
                    orderNumber: props.orderNumber,
                }).finally(() => {
                    confirmationStore.busy = false
                })
                messageStore.fireGraphQLResult(
                    results,
                    'Order cancelled, you will receive a refund in 3-5 business days.',
                )
                if (results.data?.orderCancel) {
                    close()
                }
            },
        })
    }
</script>
<template>
    <ButtonsBase
        size="sm"
        variant="warning"
        :loading="fetching"
        @click="onCancelClick"
    >
        Cancel Order
    </ButtonsBase>
</template>
