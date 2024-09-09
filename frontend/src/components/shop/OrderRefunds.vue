<script setup lang="ts">
    import { mdiCreditCardRefundOutline } from '@mdi/js'
    import dayjs from 'dayjs'

    defineProps<{
        refunds: Array<{
            id: number
            amount: number
            reason: string
            createdAt: number
            status: string
            notes?: string | null
        }>
    }>()
</script>
<template>
    <div>
        <h3 class="font-medium text-xl mb-2">
            <SvgIcon class="inline-block" :icon="mdiCreditCardRefundOutline" />
            Refunds
        </h3>
        <div
            v-for="refund in refunds"
            :key="refund.id"
            class="not-last:border-b not-last:pb-2 not-first:mt-2 border-b-primary-500"
        >
            <div class="flex justify-between">
                <div class="grid grid-cols-[10rem,1fr]">
                    <span class="label-primary font-medium">Date Time:</span>
                    <span>
                        {{ dayjs(refund.createdAt).format('lll') }}
                    </span>
                    <span class="label-primary font-medium">Reason:</span>
                    <span>
                        {{ refund.reason }}
                    </span>

                    <template v-if="refund.notes">
                        <span class="label-primary font-medium">
                            <span v-if="refund.status === 'declined'">
                                Declined Reason:
                            </span>
                            <span v-else> Notes: </span>
                        </span>
                        <span>
                            {{ refund.notes }}
                        </span>
                    </template>
                </div>
                <div>
                    <p>
                        <span> Amount: </span>
                        <LabelsMoney
                            class="font-medium"
                            :class="{
                                'label-primary': refund.status === 'approved',
                                'label-error': refund.status === 'declined',
                                'label-warning': refund.status === 'pending',
                            }"
                            :value="refund.amount"
                        />
                    </p>
                    <p
                        class="capitalize text-end"
                        :class="{
                            'label-primary': refund.status === 'approved',
                            'label-error': refund.status === 'declined',
                            'label-warning': refund.status === 'pending',
                        }"
                    >
                        {{ refund.status }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
