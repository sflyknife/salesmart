<script setup lang="ts">
    import { mdiCreditCardRefundOutline } from '@mdi/js'
    import dayjs from 'dayjs'
    import { useAdminOrderRefundsQuery } from '~~/graphql/queries/admin/order-refunds.hook'

    const props = defineProps<{
        orderNumber: string
    }>()

    const { data } = useAdminOrderRefundsQuery({
        variables: {
            orderNumber: computed(() => props.orderNumber),
        },
        requestPolicy: 'cache-and-network',
    })
</script>
<template>
    <div>
        <h3 class="font-medium text-xl mb-2">
            <SvgIcon class="inline-block" :icon="mdiCreditCardRefundOutline" />
            Refunds
        </h3>
        <div
            v-for="refund in data?.order?.refunds.data"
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
                            :value="refund.amount"
                        />
                    </p>
                    <p
                        v-if="refund.status !== 'pending'"
                        class="capitalize text-end"
                        :class="{
                            'label-primary': refund.status === 'approved',
                            'label-error': refund.status === 'declined',
                        }"
                    >
                        {{ refund.status }}
                    </p>
                </div>
            </div>
            <div class="flex">
                <div v-if="refund.images.data.length" class="w-1/3 mt-2 pr-4">
                    <div
                        :class="{
                            'grid grid-cols-2 gap-2':
                                refund.images.data.length > 1,
                        }"
                    >
                        <div
                            v-for="image in refund.images.data"
                            :key="image.id"
                            class="rounded"
                        >
                            <UploadedImage
                                rounded
                                class="block"
                                :src="image.path"
                            />
                        </div>
                    </div>
                </div>
                <div
                    :class="{
                        'w-full': !refund.images.data.length,
                        grow: refund.images.data.length,
                    }"
                >
                    <div
                        v-for="item in refund.items.data"
                        :key="item.id"
                        class="grid grid-cols-[6rem,1fr,4rem,4rem,4rem] rounded p-2 gap-4 pane-secondary items-center mt-4 w-full"
                    >
                        <UploadedImage
                            class="rounded-l"
                            :src="
                                item.orderItem.snapshot.product.primaryImage
                                    ?.path
                            "
                        />
                        <div>
                            {{ item.orderItem.snapshot.product.title }}
                        </div>
                        <div>
                            <LabelsMoney
                                :value="
                                    item.orderItem.salePrice ??
                                    item.orderItem.price
                                "
                            />
                        </div>
                        <div>x {{ item.quantity }}</div>
                        <div>
                            <LabelsMoney
                                :value="
                                    (item.orderItem.salePrice ??
                                        item.orderItem.price) * item.quantity
                                "
                                class="font-semibold"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <ButtonsOrderRefundActions
                v-if="refund.status === 'pending'"
                class="mt-2 w-fit ml-auto"
                :order-number="orderNumber"
                :refund-id="refund.id"
            />
        </div>
    </div>
</template>
