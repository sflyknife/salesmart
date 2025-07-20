<script setup lang="ts">
    import { useAdminOrderDeliverMutation } from '~~/graphql/mutations/admin/order-deliver.hook'

    const props = defineProps<{
        orderNumber: string
    }>()

    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()
    const { executeMutation } = useAdminOrderDeliverMutation()

    const onClick = async () => {
        confirmationStore.openConfirmation({
            title: 'Order Delivered',
            content: 'Are you sure you want to mark this order as delivered?',
            callback: async (close) => {
                confirmationStore.busy = true
                const results = await executeMutation({
                    orderNumber: props.orderNumber,
                }).finally(() => {
                    confirmationStore.busy = false
                })
                messageStore.fireGraphQLResult(
                    results,
                    'Order marked as delivered.',
                )
                if (results.data?.adminOrderDeliver) {
                    close()
                }
            },
        })
    }
</script>
<template>
    <ButtonsBase @click="onClick"> Mark Delivered </ButtonsBase>
</template>
