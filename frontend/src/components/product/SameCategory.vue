<script setup lang="ts">
    import { useCategoryQuery } from '~~/graphql/queries/category.hook'
    const props = defineProps<{
        categorySlug: string
        excludeProductSlug?: string
        count: number
    }>()
    const { data } = useCategoryQuery({
        variables: {
            slug: props.categorySlug,
            first: props.count || 4,
            page: 1,
            productSearch: props.excludeProductSlug
                ? {
                      excludes: [props.excludeProductSlug],
                  }
                : null,
        },
        requestPolicy: 'cache-and-network',
    })
</script>
<template>
    <div class="empty:hidden">
        <template v-if="data?.category?.products.data.length">
            <h2 class="text-xl font-medium my-6 p-2 pane-secondary">
                More from
                {{ data.category.title }}
                <NuxtLink
                    class="link-primary underline"
                    :to="`/category/${categorySlug}`"
                >
                    View More
                </NuxtLink>
            </h2>
            <div
                class="relative overflow-x-auto overflow-y-hidden md:static md:overflow-visible"
            >
                <div
                    class="grid gap-8 w-fit"
                    :style="{
                        gridTemplateColumns: `repeat(${count}, 1fr)`,
                    }"
                >
                    <ProductFeatured
                        v-for="product in data?.category?.products.data"
                        :key="product.slug"
                        :product="product"
                        variant="secondary"
                        class="min-w-[50vw] md:min-w-[unset]"
                    />
                </div>
            </div>
        </template>
    </div>
</template>
