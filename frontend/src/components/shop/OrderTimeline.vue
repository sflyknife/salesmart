<script setup lang="ts">
    import {
        mdiCheckBold,
        mdiPackage,
        mdiPackageCheck,
        mdiPackageDown,
        mdiReceiptTextCheck,
        mdiReceiptTextClock,
        mdiReceiptTextRemove,
        mdiTransferRight,
        mdiTruckCheck,
        mdiTruckDelivery,
        mdiTruckFlatbed,
    } from '@mdi/js'
    import type { OrderStatusType } from '~/types/order'

    const props = defineProps<{
        status: OrderStatusType
    }>()
    const isNormal = computed(
        () => props.status !== 'cancelled' && props.status !== 'declined',
    )
    const timelineProgress = computed(() => {
        switch (props.status) {
            case 'processing':
                return 1
            case 'dispatched':
                return 2
            case 'delivered':
                return 3
            default:
                return 0
        }
    })
    const awaitingText = computed(() =>
        isNormal.value ? 'Awaiting' : 'Cancelled',
    )
</script>
<template>
    <div
        class="grid grid-cols-[2fr,1.5fr,2fr,1.5fr,2fr,1.5fr,2fr] gap-x-2 text-center items-center"
    >
        <div
            :class="{
                'label-primary': isNormal,
                'label-error': !isNormal,
            }"
        >
            <SvgIcon
                class="inline-block"
                :class="{
                    'animate-bounce w-8 h-8': status === 'pending',
                }"
                :icon="
                    timelineProgress > 0
                        ? mdiReceiptTextCheck
                        : status === 'pending'
                          ? mdiReceiptTextClock
                          : mdiReceiptTextRemove
                "
            />
            <br />
            {{
                status === 'cancelled'
                    ? 'Cancelled'
                    : status === 'declined'
                      ? 'Declined'
                      : status === 'pending'
                        ? 'Pending'
                        : 'Confirmed'
            }}
        </div>
        <div
            class="mx-4 relative"
            :class="{
                'border-dotted box-seoncdary': timelineProgress === 0,
                'box-primary': isNormal && status !== 'pending',
            }"
        >
            <SvgIcon
                :class="isNormal ? 'label-primary' : 'opacity-50'"
                :icon="timelineProgress === 0 ? mdiTransferRight : mdiCheckBold"
                class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 pane"
            />
        </div>
        <div
            :class="{
                'label-primary': timelineProgress > 0,
                'opacity-50': !isNormal,
            }"
        >
            <SvgIcon
                class="inline-block"
                :class="{
                    'animate-bounce w-8 h-8': timelineProgress === 1,
                }"
                :icon="timelineProgress > 1 ? mdiPackageCheck : mdiPackageDown"
            />
            <br />
            {{
                timelineProgress > 1
                    ? 'Processed'
                    : timelineProgress === 1
                      ? 'Processing'
                      : awaitingText
            }}
        </div>
        <div
            class="mx-4 relative"
            :class="{
                'border-dotted box-seoncdary': ![
                    'dispatched',
                    'delivered',
                ].includes(status),
                'box-primary': ['dispatched', 'delivered'].includes(status),
            }"
        >
            <SvgIcon
                :class="isNormal ? 'label-primary' : 'opacity-50'"
                :icon="timelineProgress > 1 ? mdiCheckBold : mdiTransferRight"
                class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 pane"
            />
        </div>
        <div
            :class="{
                'label-primary': ['dispatched', 'delivered'].includes(status),
                'opacity-50': !isNormal,
            }"
        >
            <SvgIcon
                class="inline-block"
                :class="{
                    'animate-dash-x w-8 h-8': timelineProgress === 2,
                }"
                :icon="
                    timelineProgress < 2
                        ? mdiTruckFlatbed
                        : timelineProgress === 2
                          ? mdiTruckDelivery
                          : mdiTruckCheck
                "
            />
            <br />
            {{
                timelineProgress < 2
                    ? awaitingText
                    : timelineProgress === 2
                      ? 'On Route'
                      : 'Dispatched'
            }}
        </div>
        <div
            class="mx-4 relative"
            :class="{
                'border-dotted box-seoncdary': status !== 'delivered',
                'box-primary': status === 'delivered',
            }"
        >
            <SvgIcon
                :class="isNormal ? 'label-primary' : 'opacity-50'"
                :icon="timelineProgress > 1 ? mdiCheckBold : mdiTransferRight"
                class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 pane"
            />
        </div>
        <div
            :class="{
                'label-primary': status === 'delivered',
                'opacity-50': !isNormal,
            }"
        >
            <SvgIcon
                class="inline-block"
                :class="{
                    'animate-wiggle w-8 h-8': status === 'delivered',
                }"
                :icon="status === 'delivered' ? mdiPackageCheck : mdiPackage"
            />
            <br />
            {{ status === 'delivered' ? 'Delivered' : awaitingText }}
        </div>
    </div>
</template>
