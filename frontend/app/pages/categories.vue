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
        <div class="container mx-auto flex flex-col h-full">
            <h1 class="text-2xl font-medium py-8">
                Browse all Categories ({{
                    data?.categories.paginatorInfo.total
                }})
            </h1>
            <div v-if="error" class="text-error-500">
                {{ error.message }}
            </div>
            <div v-if="data?.categories.data">
                <div class="grid grid-cols-4 gap-4">
                    <div
                        v-for="category in data.categories.data"
                        :key="category.id"
                        class="pane-primary rounded shadow-lg hover:-translate-y-1 transition-transform"
                    >
                        <NuxtLink
                            class="block"
                            :to="`/category/${category.slug}`"
                        >
                            <div class="aspect-[16/10] w-full">
                                <UploadedImage
                                    object-fit="cover"
                                    class="rounded-t block overflow-hidden aspect-[16/10]"
                                    :src="category.primaryImage?.path"
                                />
                            </div>
                            <div class="p-2">
                                <div class="font-medium text-lg">
                                    {{ category.title }}
                                </div>
                            </div>
                        </NuxtLink>
                    </div>
                </div>
            </div>
            <div class="grow"></div>
            <div class="pb-12 mt-12">
                <LayoutPagination
                    v-model:current-page="page"
                    class="mx-auto w-fit"
                    :total-pages="data?.categories.paginatorInfo.lastPage ?? 1"
                />
            </div>
        </div>
    </div>
</template>
