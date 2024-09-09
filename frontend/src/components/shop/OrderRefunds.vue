<script setup lang="ts">
    import { mdiCreditCardRefundOutline } from '@mdi/js'
    import dayjs from 'dayjs'

    defineProps<{
        refunds: Array<{
            id: number
            amount: number
            reason: string
            createdAt: number
        }>
    }>()
</script>
<template>
    <div>
        <h3 class="font-medium text-xl mb-2">
            <SvgIcon class="inline-block" :icon="mdiCreditCardRefundOutline" />
            Refunds
        </h3>
        <div v-for="refund in refunds" :key="refund.id">
            <div class="flex justify-between">
                <p class="grid grid-cols-[10rem,1fr]">
                    <span class="label-primary font-medium">Refund Date:</span>
                    {{ dayjs(refund.createdAt).format('lll') }}
                </p>
                <p>
                    <span> Amount: </span>
                    <LabelsMoney
                        class="label-primary font-medium"
                        :value="refund.amount"
                    />
                </p>
            </div>
            <p class="grid grid-cols-[10rem,1fr]">
                <span class="label-primary font-medium">Reason:</span>
                {{ refund.reason }}
            </p>
        </div>
    </div>
</template>
