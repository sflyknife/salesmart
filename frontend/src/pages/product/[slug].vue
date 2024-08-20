<script setup lang="ts">
    import { useProductQuery } from '~~/graphql/queries/product.hook'
    const route = useRoute()
    const slug = route.params.slug as string
    const { data } = await useProductQuery({
        variables: {
            slug: slug,
        },
        requestPolicy: 'cache-and-network',
    })
    if (!data.value?.product) {
        throw createError({
            statusCode: 404,
            message: 'Product not found',
        })
    }
</script>
<template>
    <div v-if="data?.product">
        <h1>{{ data.product.title }}</h1>
    </div>
</template>
