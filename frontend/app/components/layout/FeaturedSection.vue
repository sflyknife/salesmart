<script setup lang="ts">
    import type { ProductListFragment } from '~~/graphql/fragments/product-list-fragment.hook'
    defineProps<{
        products: ProductListFragment[]
    }>()
</script>
<template>
    <!-- Featured Products -->
    <section class="pane-secondary-dark py-8 mg:py-12 lg:py-20">
        <div class="mx-auto container">
            <h2
                class="text-3xl font-bold md:text-center mb-8 lg:mb-10 text-primary-600 dark:text-primary-400"
            >
                Featured Products
            </h2>
            <div
                class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-6 lg:gap-8"
            >
                <ProductFeatured
                    v-for="product in products"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </div>
    </section>
</template>
