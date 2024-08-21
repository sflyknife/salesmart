<script setup lang="ts">
    import { useAdminCategoriesQuery } from '~~/graphql/queries/admin/categories.hook'
    import { useCategoryCreateMutation } from '~~/graphql/mutations/product/category-create.hook'
    import type { CategoryCreateInput } from '~~/graphql/types'
    import { mdiFileTableBoxMultiple } from '@mdi/js'
    import { useAdminCategoryDeleteMutation } from '~~/graphql/mutations/admin/category-delete.hook'

    const currentPage = useRoutePaginator()
    const rows = 12
    const messageStore = useMessageStore()
    const confirmationStore = useConfirmationStore()

    const { data, executeQuery, fetching } = useAdminCategoriesQuery({
        variables: {
            first: rows,
            page: currentPage,
        },
        requestPolicy: 'cache-and-network',
    })
    const categoryModalOpen = shallowRef(false)

    const {
        executeMutation: createCategory,
        fetching: creating,
        error,
    } = useCategoryCreateMutation()

    const { executeMutation: deleteCategory } = useAdminCategoryDeleteMutation()

    const onCreate = async (input: CategoryCreateInput) => {
        const resp = await createCategory({
            input,
        })
        if (resp.data?.categoryCreate) {
            categoryModalOpen.value = false
            executeQuery({
                variables: {
                    first: rows,
                    page: currentPage,
                },
            })
        }
    }

    const onEdit = () => {
        messageStore.fireToastMessage({
            message: 'Edit category ' + new Date(),
            type: 'info',
        })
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
                        if (resp.data?.adminCategoryDelete) {
                            executeQuery({
                                variables: {
                                    first: rows,
                                    page: currentPage,
                                },
                            })
                            messageStore.fireToastMessage({
                                message: 'Category deleted',
                                type: 'success',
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
            <ButtonsBase @click="categoryModalOpen = true">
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
                            @edit="onEdit"
                            @delete="onDelete(item.id)"
                        />
                    </div>
                </template>
                <template #empty> No categories found. </template>
            </LayoutGrid>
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
