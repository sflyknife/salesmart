<script setup lang="ts">
    import type { OrderReturnItem } from '~/types/order'

    const props = defineProps<{
        orderNumber: string
        items: OrderReturnItem[]
    }>()
    const quantities = ref<Record<number, number>>({})

    props.items.forEach((item) => {
        quantities.value[item.id] = 1
    })

    const emit = defineEmits<{
        submit: [Record<number, number>]
    }>()

    const onSubmit = () => {
        emit('submit', quantities.value)
    }
</script>
<template>
    <form @submit.prevent="onSubmit">
        <div
            class="grid grid-cols-[9rem,1fr,7rem,8rem] gap-4 pr-4 py-1 font-medium"
        >
            <div></div>
            <div>Product</div>
            <div class="text-right">Unit Price</div>
            <div class="text-right">Quantity</div>
        </div>
        <div class="max-h-[50dvh] overflow-y-auto overflow-x-hidden">
            <ShopOrderReturnItem
                v-for="item in items"
                :key="item.id"
                class="pane-secondary rounded not-last:mb-2"
                :item="item"
                :quantity="quantities[item.id] ?? 1"
                editable
                @update:quantity="quantities[item.id] = $event"
            />
        </div>
    </form>
</template>
