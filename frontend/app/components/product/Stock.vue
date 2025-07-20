<script setup lang="ts">
    import { mdiContentSaveEditOutline } from '@mdi/js'
    import { useAdminProductStockSaveMutation } from '~~/graphql/mutations/admin/product-stock-save.hook'

    const props = defineProps<{
        warehouse: {
            id: number
            title: string
        }
        productId: number
        stock: number
    }>()

    const { executeMutation: updateStock, fetching: updating } =
        useAdminProductStockSaveMutation()
    const messageStore = useMessageStore()

    const stock = shallowRef(props.stock)

    const onSave = async () => {
        const resp = await updateStock({
            input: {
                productId: props.productId,
                warehouseId: props.warehouse.id,
                quantity: stock.value,
            },
        })
        messageStore.fireGraphQLResult(resp, 'Stock updated')
    }

    watch(
        () => props.stock,
        (value) => {
            stock.value = value
        },
    )
</script>
<template>
    <div class="grid grid-cols-2 items-center">
        <label class="label-primary" :for="`stock-${warehouse.id}`">{{
            warehouse.title
        }}</label>
        <div class="flex">
            <ControlsInput
                :id="`stock-${warehouse.id}`"
                v-model="stock"
                size="sm"
                class="grow rounded-l"
                type="number"
                name="stock"
                min="0"
                @blur="onSave"
            />
            <ButtonsIcon
                :icon="mdiContentSaveEditOutline"
                size="sm"
                class="rounded-r"
                :loading="updating"
                :rounded="false"
                @click="onSave"
            />
        </div>
    </div>
</template>
