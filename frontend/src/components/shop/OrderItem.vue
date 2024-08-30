<script setup lang="ts">
    import type { OrderItemFragment } from '~~/graphql/fragments/order-item-fragment.hook'

    const props = defineProps<{
        item: OrderItemFragment
    }>()
    const unitPrice = computed(() => {
        return props.item.salePrice || props.item.price
    })
</script>
<template>
    <div
        class="grid grid-cols-[9rem,1fr,7rem,4rem,8rem] items-center gap-4 pr-4"
    >
        <div>
            <UploadedImage
                :src="item.snapshot.product.primaryImage?.path"
                :alt="item.snapshot.product.title"
                class="aspect-[4/3] block rounded-l-lg [&>img]:blcok [&>img]:rounded-l-lg"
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
        <div>x {{ item.quantity }}</div>
        <div class="text-right">
            <LabelsMoney
                :value="unitPrice * item.quantity"
                class="font-semibold text-2xl"
            />
            <div v-if="item.salePrice" class="line-through text-sm">
                <LabelsMoney :value="item.price * item.quantity" />
            </div>
        </div>
    </div>
</template>
