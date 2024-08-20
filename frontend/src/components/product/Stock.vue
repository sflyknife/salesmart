<script setup lang="ts">
    defineProps<{
        warehouse: {
            id: number
            title: string
        }
    }>()
    const stock = defineModel<number>({
        default: 0,
    })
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
            />
            <ButtonsRowActions
                size="sm"
                class="[&>button:last-child]:rounded-r"
            />
        </div>
    </div>
</template>
