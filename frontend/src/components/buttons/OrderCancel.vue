<script setup lang="ts">
    const props = defineProps<{
        orderNumber: string
    }>()

    const orderCancelModelOpen = ref(false)
</script>
<template>
    <ButtonsBase
        size="sm"
        variant="warning"
        @click="orderCancelModelOpen = true"
    >
        Cancel Order
        <DialogsOrderCancel
            v-model="orderCancelModelOpen"
            :order-number="props.orderNumber"
        />
    </ButtonsBase>
</template>
