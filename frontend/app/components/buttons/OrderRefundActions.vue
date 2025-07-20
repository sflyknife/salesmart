<script setup lang="ts">
    import { useAdminOrderRefundProcessMutation } from '~~/graphql/mutations/admin/order-refund-process.hook'
    const { executeMutation, fetching } = useAdminOrderRefundProcessMutation()

    const props = defineProps<{
        orderNumber: string
        refundId: number
    }>()
    const actionType = ref<'approve' | 'decline' | null>(null)

    const messageStore = useMessageStore()

    const onSubmit = async (e: Event) => {
        if (!actionType.value) return
        const form = e.target as HTMLFormElement
        const formData = new FormData(form)
        const reason = formData.get('reason') as string

        const resp = await executeMutation({
            orderNumber: props.orderNumber,
            input: {
                refundId: props.refundId,
                approved: actionType.value === 'approve',
                notes: reason,
            },
        })
        messageStore.fireGraphQLResult(
            resp,
            `Refund ${actionType.value}d successfully.`,
        )

        if (resp.data?.adminOrderRefundProcess) {
            actionType.value = null
        }
    }
</script>
<template>
    <div>
        <ButtonsBase
            class="mr-[1px] rounded-l"
            :rounded="false"
            @click="actionType = 'approve'"
            >Approve</ButtonsBase
        >
        <ButtonsBase
            variant="danger"
            class="rounded-r"
            :rounded="false"
            @click="actionType = 'decline'"
            >Decline</ButtonsBase
        >
        <OverlaysDialog
            :model-value="Boolean(actionType)"
            :title="
                actionType === 'approve' ? 'Approve Refund' : 'Decline Refund'
            "
            @update:model-value="actionType = null"
        >
            <form id="refund-process-form" @submit.prevent="onSubmit">
                <ControlsTextarea
                    class="rounded block w-full mb-4"
                    rows="3"
                    :placeholder="
                        actionType === 'approve'
                            ? 'Notes for approving refund'
                            : 'Reason for declining refund'
                    "
                    required
                    name="reason"
                />
            </form>
            <template #buttons="{ close }">
                <ButtonsBase variant="secondary" @click="close"
                    >Cancel</ButtonsBase
                >
                <ButtonsBase
                    class="ml-2"
                    :variant="actionType === 'approve' ? 'primary' : 'danger'"
                    :loading="fetching"
                    type="submit"
                    form="refund-process-form"
                >
                    {{ actionType === 'approve' ? 'Approve' : 'Decline' }}
                </ButtonsBase>
            </template>
        </OverlaysDialog>
    </div>
</template>
