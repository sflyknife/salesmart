<script setup lang="ts">
    import { useCategoryQuery } from '~~/graphql/queries/category.hook'
    const route = useRoute()
    const slug = route.params.slug as string
    const messageStore = useMessageStore()
    const { data, error } = await useCategoryQuery({
        variables: {
            slug: slug,
        },
    })
    if (error.value) {
        messageStore.fireToastMessage({
            message: 'Category not found',
            type: 'error',
        })
    }
</script>
<template>
    <div class="pane h-full">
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
                {{ data!.category!.title }}
            </div>
            <h1 class="text-6xl label-primary mb-8">
                {{ data!.category!.title }}
            </h1>
            <p>
                {{ data!.category!.description }}
            </p>
        </div>
    </div>
</template>
