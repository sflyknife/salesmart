<script setup lang="ts">
    import type { OrderReturnItem } from '~/types/order'
    import { useOrderRefundRequestMutation } from '~~/graphql/mutations/order-refund-request.hook'
    import type { OrderRefundRequestInput } from '~~/graphql/types'

    const props = defineProps<{
        orderNumber: string
        items: OrderReturnItem[]
    }>()
    const reason = ref<string>('')
    const attachment = ref<File | null>(null)
    const { executeMutation, fetching } = useOrderRefundRequestMutation()
    const messageStore = useMessageStore()
    const open = defineModel<boolean>()

    const onSubmit = async (items: Record<number, number>) => {
        console.log(items)
        if (!reason.value) {
            messageStore.fireToastMessage({
                message: 'Please provide a reason for the refund.',
                type: 'error',
            })
            return
        }
        const input: OrderRefundRequestInput = {
            reason: reason.value,
            refundItems: Object.entries(items)
                .filter(([_, qty]) => qty)
                .map(([id, quantity]) => ({
                    id: parseInt(id),
                    quantity,
                })),
            attachment: attachment.value,
        }
        const resp = await executeMutation({
            orderNumber: props.orderNumber,
            input,
        })
        messageStore.fireGraphQLResult(
            resp,
            'Refund request submitted successfully.',
        )
        if (resp.data?.orderRefundRequest) {
            open.value = false
        }
    }
    const onFileChange = (e: Event) => {
        const target = e.target as HTMLInputElement
        if (target.files) {
            attachment.value = target.files[0]
        }
    }
</script>
<template>
    <OverlaysDialog v-model="open" title="Refund Request">
        <div class="form-field gap-2">
            <label for="reason" class="label-primary">
                Reason for refund
            </label>
            <ControlsTextarea
                id="reason"
                v-model="reason"
                class="rounded"
                rows="3"
                placeholder="Please provide a reason for the refund"
            ></ControlsTextarea>
            <div class="label-primary">Attachments</div>
            <ControlsFile
                file-type="image"
                class="w-full rounded"
                @change="onFileChange"
            />
        </div>
        <FormsRefundItems
            id="order-refund-request-form"
            class="mb-4"
            :order-number="orderNumber"
            :items="items"
            @submit="onSubmit"
        />
        <template #buttons="{ close }">
            <ButtonsBase
                variant="secondary"
                :disabled="fetching"
                @click="close()"
            >
                Cancel
            </ButtonsBase>
            <ButtonsBase
                variant="primary"
                class="ml-2"
                type="submit"
                form="order-refund-request-form"
                :loading="fetching"
            >
                Request Refund
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
