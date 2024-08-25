<script setup lang="ts">
    defineProps<{
        summary: {
            total: number
            shipping?: number
            gst: number
            grandTotal: number
        }
    }>()
</script>
<template>
    <div class="justify-self-end p-4 w-full h-fit">
        <h2 class="font-medium text-2xl label-primary mb-4">Cart summary</h2>
        <dl
            class="grid grid-cols-2 justify-between items-center w-full [&>dd]:text-right"
        >
            <dt>Item total:</dt>
            <dd>
                <LabelsMoney :value="summary.total" />
            </dd>
            <template v-if="summary.shipping">
                <dt>Shipping:</dt>
                <dd>
                    <LabelsMoney :value="summary.shipping" />
                </dd>
            </template>
            <dt class="text-sm">GST (included)</dt>
            <dd>
                <LabelsMoney class="text-sm" :value="summary.gst" />
            </dd>
            <dt class="font-medium label-primary text-xl">Total:</dt>
            <dd class="font-medium label-primary text-xl">
                <LabelsMoney :value="summary.grandTotal" />
            </dd>
        </dl>
    </div>
</template>
