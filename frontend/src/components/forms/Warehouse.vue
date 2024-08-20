<script setup lang="ts">
    import type { WarehouseFragment } from '~~/graphql/fragments/warehouse-fragment.hook'
    defineProps<{
        warehouse: WarehouseFragment
    }>()

    defineEmits<{
        submit: [WarehouseFragment]
    }>()
    const onSubmit = () => {
        console.log('submit')
    }
</script>
<template>
    <div>
        <form @submit.prevent="onSubmit"></form>
    </div>
</template>
