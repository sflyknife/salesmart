<script setup lang="ts">
    import { useAdminCategoriesQuery } from '~~/graphql/queries/admin/admin-categories.hook'
    import { useCategoryCreateMutation } from '~~/graphql/mutations/product/categoryCreate.hook'
    import type { CategoryCreateInput } from '~~/graphql/types'
    import { mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    const { data, executeQuery } = useAdminCategoriesQuery({
        variables: {
            first: 20,
        },
        requestPolicy: 'cache-and-network',
    })
    const categoryModalOpen = shallowRef(false)

    const {
        executeMutation: createCategory,
        fetching: creating,
        error,
    } = useCategoryCreateMutation()

    const onCreate = async (input: CategoryCreateInput) => {
        const resp = await createCategory({
            input,
        })
        if (resp.data?.categoryCreate) {
            categoryModalOpen.value = false
            executeQuery({
                variables: {
                    first: 20,
                },
            })
        }
    }
    watch(data, (d) => console.log(d))
</script>
<template>
    <div class="h-full flex flex-col">
        <form class="flex" @submit.prevent>
            <ControlsInput
                name="Search"
                placeholder="Search"
                class="rounded-l-lg"
            />
            <button class="button-primary px-4 py-2 rounded-r-lg">
                Search
            </button>
            <div class="flex-grow"></div>
            <ButtonsBase @click="categoryModalOpen = true">
                New Category
            </ButtonsBase>
        </form>
        <ClientOnly>
            <div class="flex flex-col flex-grow pt-4">
                <div
                    class="grid grid-cols-[8rem,1fr,3fr,6rem] border-b-primary-500/50 border-b-2 py-2 gap-x-4"
                >
                    <div></div>
                    <div>Name</div>
                    <div>Description</div>
                    <div></div>
                </div>
                <div
                    v-for="category in data?.categories.data"
                    :key="category.id"
                    class="grid grid-cols-[8rem,1fr,3fr,6rem] border-b-primary-500/50 border-b py-2 gap-x-4"
                >
                    <div>
                        <UploadedImage
                            class="aspect-[4/3] rounded object-cover"
                            :src="category.primaryImage?.path"
                        />
                    </div>
                    <div>{{ category.title }}</div>
                    <div class="text-sm">
                        {{ category.description }}
                    </div>
                    <div class="text-right">
                        <ButtonsIcon
                            size="sm"
                            :icon="mdiPencil"
                            :rounded="false"
                            class="rounded-l mr-[1px]"
                        />
                        <ButtonsIcon
                            size="sm"
                            variant="error"
                            :icon="mdiTrashCanOutline"
                            :rounded="false"
                            class="rounded-r"
                        />
                    </div>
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
            <OverlaysDialog
                v-model="categoryModalOpen"
                title="New Category"
                backdrop
            >
                <FormsCategory
                    id="category-form"
                    :category-id="null"
                    @submit:create="onCreate"
                />
                <div v-if="error" class="text-red-500">
                    {{ error.message }}
                </div>
                <template #buttons="{ close }">
                    <ButtonsBase
                        variant="secondary"
                        class="mr-2"
                        :disabled="creating"
                        @click="close"
                        >Cancel</ButtonsBase
                    >
                    <ButtonsBase
                        type="submit"
                        form="category-form"
                        :loading="creating"
                        >Save</ButtonsBase
                    >
                </template>
            </OverlaysDialog>
        </ClientOnly>
    </div>
</template>
