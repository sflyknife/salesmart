<script setup lang="ts">
    import {
        mdiHelp,
        mdiPackageDown,
        mdiReceiptTextClock,
        mdiReceiptTextRemove,
        mdiTruckCheck,
        mdiTruckDelivery,
    } from '@mdi/js'
    import { computed } from 'vue'
    import type { OrderStatusType } from '~/types/order'
    const props = defineProps<{
        status: OrderStatusType
    }>()

    const icon = computed(() => {
        switch (props.status) {
            case 'pending':
                return mdiReceiptTextClock
            case 'processing':
                return mdiPackageDown
            case 'dispatched':
                return mdiTruckDelivery
            case 'delivered':
                return mdiTruckCheck
            case 'cancelled':
                return mdiReceiptTextRemove
            default:
                return mdiHelp
        }
    })
</script>
<template>
    <span
        class="capitalize"
        :class="{
            'label-warning': props.status === 'pending',
            'label-primary': props.status === 'delivered',
            'label-error': props.status === 'cancelled',
        }"
    >
        <SvgIcon class="inline-block w-6 h-6" :icon="icon" />
        {{ props.status }}
    </span>
</template>
