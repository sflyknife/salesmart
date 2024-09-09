<script setup lang="ts">
    defineProps<{
        order: {
            itemTotal: number
            shippingTotal: number
            taxTotal: number
            grandTotal: number
        }
    }>()
</script>
<template>
    <dl
        class="mt-4 grid w-fit ml-auto grid-cols-[1fr,auto] gap-x-4 items-center text-right"
    >
        <dt>Total:</dt>
        <dd>
            <LabelsMoney :value="order.itemTotal" />
        </dd>
        <dt>Shipping:</dt>
        <dd>
            <LabelsMoney :value="order.shippingTotal" />
        </dd>
        <dt>GST:</dt>
        <dd>
            <LabelsMoney :value="order.taxTotal" />
        </dd>
        <dt class="font-semibold text-xl label-primary">Grand Total:</dt>
        <dd class="font-semibold text-xl label-primary">
            <LabelsMoney :value="order.grandTotal" />
        </dd>
    </dl>
</template>
