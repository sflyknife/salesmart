<script setup lang="ts">
    import { useProductsQuery } from '~~/graphql/queries/products.hook'

    const { data } = await useProductsQuery({
        variables: {
            first: 8,
        },
        requestPolicy: 'cache-and-network',
    })
</script>
<template>
    <div>
        <LayoutBanner />
        <LayoutFeaturedSection
            v-if="data?.products.data"
            class="px-2 lg:px-0"
            :products="data.products.data"
        />
        <LayoutFeaturedLinks />
    </div>
</template>
