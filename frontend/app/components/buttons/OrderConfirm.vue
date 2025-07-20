<script setup lang="ts">
    import { useAdminOrderAcceptMutation } from '~~/graphql/mutations/admin/order-accept.hook'

    const props = defineProps<{
        orderNumber: string
    }>()

    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()
    const { executeMutation } = useAdminOrderAcceptMutation()

    const onClick = async () => {
        confirmationStore.openConfirmation({
            title: 'Accept Order',
            content: 'Are you sure you want to accept this order?',
            callback: async (close) => {
                confirmationStore.busy = true
                const results = await executeMutation({
                    orderNumber: props.orderNumber,
                }).finally(() => {
                    confirmationStore.busy = false
                })
                messageStore.fireGraphQLResult(
                    results,
                    'Order accepted, now you can process the order.',
                )
                if (results.data?.adminOrderAccept) {
                    close()
                }
            },
        })
    }
</script>
<template>
    <ButtonsBase @click="onClick"> Accept Order </ButtonsBase>
</template>
