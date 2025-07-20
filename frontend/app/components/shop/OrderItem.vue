<script setup lang="ts">
    import type { OrderItemFragment } from '~~/graphql/fragments/order-item-fragment.hook'

    const props = defineProps<{
        item: OrderItemFragment
        selectable?: boolean
    }>()

    const unitPrice = computed(() => {
        return props.item.salePrice || props.item.price
    })

    const seleted = defineModel<boolean>('selected', {
        type: Boolean,
        default: false,
    })
</script>
<template>
    <div
        class="grid items-center gap-4 pr-4"
        :class="{
            'grid-cols-[9rem,1fr,7rem,4rem,8rem]': !selectable,
            'grid-cols-[2rem,9rem,1fr,7rem,4rem,8rem]': selectable,
            'box-primary ring': selected,
        }"
    >
        <div v-if="selectable" class="w-full text-right">
            <ControlsCheckbox v-model="seleted" />
        </div>
        <div>
            <UploadedImage
                :src="item.snapshot.product.primaryImage?.path"
                :alt="item.snapshot.product.title"
                class="aspect-[4/3] block [&>img]:blcok"
                :class="{
                    'rounded-r-lg [&>img]:rounded-l-lg': !selectable,
                }"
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
        <div class="text-right">
            <p>x {{ item.quantity }}</p>
            <p v-if="item.refunded">
                <span class="label-error">- {{ item.refunded }}</span>
            </p>
        </div>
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
