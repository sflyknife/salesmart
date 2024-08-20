<script setup lang="ts">
    import { mdiPlus } from '@mdi/js'
    import type { AdminProductFragment } from '~~/graphql/fragments/admin-product-fragment.hook'
    defineProps<{
        product: AdminProductFragment
    }>()
</script>
<template>
    <div>
        <h3 class="text-xl font-medium flex justify-between mb-4">
            <span>Stocks</span>
            <ButtonsIcon :icon="mdiPlus" size="sm" />
        </h3>
        <ProductStock :warehouse="{ id: 1, title: 'Henderson warehouse' }" />
    </div>
</template>
