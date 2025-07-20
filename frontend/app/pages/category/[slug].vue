<script setup lang="ts">
    import { useCategoryQuery } from '~~/graphql/queries/category.hook'
    const route = useRoute()
    const slug = route.params.slug as string
    const messageStore = useMessageStore()

    const currentPage = useRoutePaginator()
    const rows = 12

    const { data, error } = await useCategoryQuery({
        variables: {
            slug: slug,
            page: currentPage,
            first: rows,
        },
        requestPolicy: 'cache-and-network',
    })
    if (error.value) {
        messageStore.fireToastMessage({
            message: 'Category not found',
            type: 'error',
        })
    }
    if (!data.value?.category) {
        throw createError({
            statusCode: 404,
            message: 'Category not found',
        })
    }
</script>
<template>
    <div v-if="data?.category" class="pane h-full">
        <div class="container mx-auto">
            <div class="py-8">
                <NuxtLink href="/" class="link-primary underline"
                    >Sale Smart</NuxtLink
                >
                /
                <NuxtLink href="/categories" class="link-primary underline"
                    >Categories</NuxtLink
                >
                /
                {{ data.category.title }}
            </div>
            <h1 class="text-6xl label-primary mb-8">
                {{ data.category.title }}
            </h1>
            <p>
                {{ data.category.description }}
            </p>
            <div
                class="grid sm:grid-cols-3 grid-cols-2 md:grid-cols-4 gap-8 my-12"
            >
                <ProductFeatured
                    v-for="product in data.category.products.data"
                    :key="product.slug"
                    :product="product"
                    variant="primary"
                />
            </div>
            <div
                v-if="!data.category.products.data?.length"
                class="text-center"
            >
                Opps, no products found in this category. We are working hard to
                add more products.
            </div>
            <LayoutPagination
                v-model="currentPage"
                class="w-fit mx-auto my-10"
                :total-pages="data.category.products.paginatorInfo.lastPage"
            />
        </div>
    </div>
</template>
