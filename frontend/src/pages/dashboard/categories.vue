<script setup lang="ts">
    import { useAdminCategoriesQuery } from '~~/graphql/queries/admin/admin-categories.hook'
    const { data } = useAdminCategoriesQuery({})
</script>
<template>
    <div class="h-full flex flex-col">
        <form class="flex" @submit.prevent>
            <FormsInput
                name="Search"
                placeholder="Search"
                class="rounded-l-lg"
            />
            <button class="button-primary px-4 py-2 rounded-r-lg">
                Search
            </button>
            <div class="flex-grow"></div>
            <ButtonsBaseButton> New Category </ButtonsBaseButton>
        </form>
        <ClientOnly>
            <div class="flex flex-col flex-grow pt-4">
                <div
                    class="grid grid-cols-[8rem,1fr,3fr,auto] border-b-primary-500/50 border-b-2 py-2"
                >
                    <div></div>
                    <div>Name</div>
                    <div>Description</div>
                    <div></div>
                </div>
                <div
                    v-for="category in data?.categories.data"
                    :key="category.id"
                >
                    <div>{{ category.title }}</div>
                    <div>{{ category.description }}</div>
                </div>
                <div
                    v-if="!data?.categories.data.length"
                    class="text-center mb-2 py-4"
                >
                    No categories found.
                </div>
                <div class="flex-grow"></div>
                <div class="flex justify-center w-fu">
                    <div class="w-8 h-8 pt-1 text-center pane-primary rounded">
                        1
                    </div>
                </div>
            </div>
        </ClientOnly>
    </div>
</template>
