<script setup lang="ts">
    import { useCategoriesQuery } from '~~/graphql/queries/categories.hook'

    const page = ref(1)
    const { data, error } = await useCategoriesQuery({
        variables: {
            page: page,
        },
    })
</script>
<template>
    <div class="h-full pane">
        <div class="container mx-auto">
            <h1 class="text-2xl font-medium my-8">Browse all Categories</h1>
            <div v-if="error" class="text-error-500">
                {{ error.message }}
            </div>
            <div v-if="data?.categories.data">
                <ul>
                    <li
                        v-for="product in data.categories.data"
                        :key="product.id"
                    >
                        {{ product.title }}
                    </li>
                </ul>
                <div>
                    Total Pages: {{ data.categories.paginatorInfo.total }}
                </div>
            </div>
        </div>
    </div>
</template>
