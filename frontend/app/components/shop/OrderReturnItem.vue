<script setup lang="ts">
    import type { OrderReturnItem } from '~/types/order'

    const props = defineProps<{
        item: OrderReturnItem
        editable?: boolean
    }>()

    const quantity = defineModel<number>('quantity', {
        default: 1,
    })

    const unitPrice = computed(() => {
        return props.item.salePrice || props.item.price
    })
</script>
<template>
    <div
        class="grid items-center gap-4 pr-4"
        :class="{
            'grid-cols-[9rem,1fr,7rem,4rem]': !editable,
            'grid-cols-[9rem,1fr,7rem,8rem]': editable,
        }"
    >
        <div>
            <UploadedImage
                :src="item.snapshot.product.primaryImage?.path"
                :alt="item.snapshot.product.title"
                class="aspect-[4/3] block [&>img]:blcok rounded-r-lg [&>img]:rounded-l-lg"
                object-fit="cover"
            />
        </div>
        <div>
            {{ item.snapshot.product.title }}
        </div>
        <div class="text-right">
            <LabelsMoney :value="unitPrice" class="font-semibold text-2xl" />
            <div v-if="item.salePrice" class="line-through text-sm">
                <LabelsMoney :value="item.price" />
            </div>
        </div>
        <div v-if="!editable">x {{ item.quantity }}</div>
        <div class="text-right">
            <ControlsInput
                v-if="editable"
                v-model="quantity"
                type="number"
                :max="item.quantity - item.refunded"
                class="w-16 rounded text-right"
                min="0"
            />
        </div>
    </div>
</template>
