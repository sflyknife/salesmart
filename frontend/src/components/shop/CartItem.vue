<script setup lang="ts">
    import { mdiTrashCan } from '@mdi/js'
    import type { CartItemWithProductType } from '~/types/shoppingCart'
    const item = defineModel<CartItemWithProductType>({
        required: true,
    })
    const unitPrice = computed(() => {
        const product = item.value.product
        return (product.onSale && product.salePrice) || product.price
    })
    defineEmits<{
        remove: []
    }>()
</script>
<template>
    <div
        class="grid grid-cols-[9rem,1fr,7rem,4rem,8rem,3rem] items-center gap-4 pr-4"
    >
        <div>
            <UploadedImage
                :src="item.product.primaryImage?.path"
                :alt="item.product.title"
                class="aspect-[4/3] block rounded-l-lg [&>img]:blcok [&>img]:rounded-l-lg"
                object-fit="cover"
            />
        </div>
        <div>
            {{ item.product.title }}
        </div>
        <div class="text-right">
            <LabelsMoney :value="unitPrice" class="font-semibold text-2xl" />
            <div
                v-if="item.product.onSale && item.product.salePrice"
                class="line-through text-sm"
            >
                <LabelsMoney :value="item.product.price" />
            </div>
        </div>
        <div>
            <ControlsInput
                :model-value="item.quantity"
                class="w-full block rounded"
                type="number"
                min="1"
                @update:model-value="
                    item = {
                        ...item,
                        quantity: Number($event) ?? item.quantity,
                    }
                "
            />
        </div>
        <div class="text-right">
            <LabelsMoney
                :value="unitPrice * item.quantity"
                class="font-semibold text-2xl"
            />
            <div
                v-if="item.product.onSale && item.product.salePrice"
                class="line-through text-sm"
            >
                <LabelsMoney :value="item.product.price * item.quantity" />
            </div>
        </div>
        <div class="text-right">
            <ButtonsIcon
                size="sm"
                :icon="mdiTrashCan"
                variant="error"
                @click="$emit('remove')"
            />
        </div>
    </div>
</template>
