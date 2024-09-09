<script setup lang="ts">
    const props = defineProps<{
        orderNumber: string
        isAdmin?: boolean
    }>()

    const orderCancelModelOpen = ref(false)
</script>
<template>
    <ButtonsBase variant="warning" @click="orderCancelModelOpen = true">
        Cancel Order
        <DialogsOrderCancel
            v-model="orderCancelModelOpen"
            :order-number="props.orderNumber"
            :is-admin="isAdmin"
        />
    </ButtonsBase>
</template>
