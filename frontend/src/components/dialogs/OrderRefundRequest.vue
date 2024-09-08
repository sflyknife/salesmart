<script setup lang="ts">
    import type { OrderReturnItem } from '~/types/order'

    defineProps<{
        orderNumber: string
        items: OrderReturnItem[]
    }>()
    const reason = ref<string>('')
    const attachment = ref<File | null>(null)
</script>
<template>
    <OverlaysDialog title="Refund Request">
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
                class="w-full rounded"
                @change="attachment = $event"
            />
        </div>
        <FormsRefundItems
            class="mb-4"
            :order-number="orderNumber"
            :items="items"
        />
        <template #buttons="{ close }">
            <ButtonsBase variant="secondary" @click="close()">
                Cancel
            </ButtonsBase>
            <ButtonsBase variant="primary" class="ml-2">
                Request Refund
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
