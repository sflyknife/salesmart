<script setup lang="ts">
    const props = defineProps<{
        item: {
            id: number
            price: number
            quantity: number
            salePrice: number
            snapshot: {
                id: number
                title: string
                description: string
                primaryImage: {
                    id: number
                    path: string
                }
            }
        }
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
                :src="item.snapshot.primaryImage?.path"
                :alt="item.snapshot.title"
                class="aspect-[4/3] block rounded-l-lg [&>img]:blcok [&>img]:rounded-l-lg"
                object-fit="cover"
            />
        </div>
        <div>
            {{ item.snapshot.title }}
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
