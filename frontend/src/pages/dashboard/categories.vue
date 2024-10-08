<script setup lang="ts">
    import { useAdminCategoriesQuery } from '~~/graphql/queries/admin/categories.hook'
    import { useCategoryCreateMutation } from '~~/graphql/mutations/product/category-create.hook'
    import type { CategoryCreateInput } from '~~/graphql/types'
    import { mdiFileTableBoxMultiple } from '@mdi/js'
    import { useAdminCategoryDeleteMutation } from '~~/graphql/mutations/admin/category-delete.hook'
    import { useCategoryUpdateMutation } from '~~/graphql/mutations/product/category-update.hook'

    const currentPage = useRoutePaginator()
    const rows = 12
    const messageStore = useMessageStore()
    const confirmationStore = useConfirmationStore()
    const categoryModalOpen = shallowRef<number | null>(null)

    const { data, executeQuery, fetching } = useAdminCategoriesQuery({
        variables: {
            first: rows,
            page: currentPage,
        },
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: updateCategory, fetching: updating } =
        useCategoryUpdateMutation()

    const {
        executeMutation: createCategory,
        fetching: creating,
        error,
    } = useCategoryCreateMutation()

    const { executeMutation: deleteCategory } = useAdminCategoryDeleteMutation()

    const onSubmit = async (input: CategoryCreateInput) => {
        if (categoryModalOpen.value) {
            const resp = await updateCategory({
                id: categoryModalOpen.value,
                input,
            })
            if (resp.data?.categoryUpdate) {
                categoryModalOpen.value = null
                executeQuery({
                    variables: {
                        first: rows,
                        page: currentPage,
                    },
                })
            }
        } else {
            const resp = await createCategory({
                input,
            })
            if (resp.data?.categoryCreate) {
                categoryModalOpen.value = null
                executeQuery({
                    variables: {
                        first: rows,
                        page: currentPage,
                    },
                })
            }
        }
    }

    const onEdit = (id: number) => {
        categoryModalOpen.value = id
    }
    const onDelete = (id: number) => {
        confirmationStore.openConfirmation({
            title: 'Delete Category',
            content: 'Are you sure you want to delete this category?',
            actionText: 'Delete',
            variant: 'danger',
            callback: () => {
                confirmationStore.busy = true
                deleteCategory({
                    id,
                })
                    .then((resp) => {
                        messageStore.fireGraphQLResult(resp, 'Category deleted')
                        if (resp.data?.adminCategoryDelete) {
                            executeQuery({
                                variables: {
                                    first: rows,
                                    page: currentPage,
                                },
                            })
                            confirmationStore.close()
                        }
                    })
                    .finally(() => {
                        confirmationStore.busy = false
                    })
            },
        })
    }
    const rowClass =
        'grid-cols-[8rem,1fr,3fr,6rem] border-b-primary-500/50 py-2 gap-x-4'
</script>
<template>
    <div class="h-full flex flex-col">
        <AdminDashboardTitle :icon="mdiFileTableBoxMultiple"
            >Categories</AdminDashboardTitle
        >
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
            <ButtonsBase @click="categoryModalOpen = 0">
                New Category
            </ButtonsBase>
        </form>
        <ClientOnly>
            <LayoutGrid
                v-model:current-page="currentPage"
                :skeleton="{
                    cols: 4,
                    rows,
                }"
                :items="data?.categories.data"
                :total-pages="data?.categories.paginatorInfo.lastPage"
                :fetching="fetching"
                :row-class="rowClass"
            >
                <template #header>
                    <div></div>
                    <div>Name</div>
                    <div>Description</div>
                    <div></div>
                </template>
                <template #default="{ item }">
                    <div>
                        <UploadedImage
                            class="image-grid"
                            :src="item.primaryImage?.path"
                            object-fit="cover"
                        />
                    </div>
                    <div>{{ item.title }}</div>
                    <div class="text-sm max-w-96">
                        {{ item.description }}
                    </div>
                    <div class="text-right">
                        <ButtonsRowActions
                            size="sm"
                            rounded
                            item-name="category"
                            @edit="onEdit(item.id)"
                            @delete="onDelete(item.id)"
                        />
                    </div>
                </template>
                <template #empty> No categories found. </template>
            </LayoutGrid>
            <OverlaysDialog
                :model-value="categoryModalOpen !== null"
                :title="categoryModalOpen ? 'Edit Category' : 'New Category'"
                backdrop
                @update:model-value="categoryModalOpen = $event ? 0 : null"
            >
                <FormsCategory
                    id="category-form"
                    :category-id="categoryModalOpen"
                    @submit:create="onSubmit"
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
                        :loading="creating || updating"
                        >Save</ButtonsBase
                    >
                </template>
            </OverlaysDialog>
        </ClientOnly>
    </div>
</template>
