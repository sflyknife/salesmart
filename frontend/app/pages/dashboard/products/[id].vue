<script setup lang="ts">
    import type { ProductData } from '~/components/forms/Product.vue'
    import { useAdminProductCreateMutation } from '~~/graphql/mutations/admin/product-create.hook'
    import { useAdminProductUpdateMutation } from '~~/graphql/mutations/admin/product-update.hook'
    import { useAdminProductQuery } from '~~/graphql/queries/admin/product.hook'
    import type {
        ProductCreateInput,
        ProductUpdateInput,
    } from '~~/graphql/types'

    const route = useRoute()
    const id = computed(() => Number(route.params.id as string) || 0)
    const messageStore = useMessageStore()
    const updatingImage = ref(false)
    const primaryImage = shallowRef<File | null>(null)

    const { data, fetching, executeQuery, resume } = useAdminProductQuery({
        variables: {
            id,
        },
        pause: computed(() => !id.value),
        requestPolicy: 'cache-and-network',
    })
    const { executeMutation: createProduct, fetching: creating } =
        useAdminProductCreateMutation()
    const { executeMutation: updateProduct, fetching: updating } =
        useAdminProductUpdateMutation()

    const saveProduct = async (
        input: ProductUpdateInput,
        successMessage?: string,
    ) => {
        const resp = await updateProduct({
            id: id.value,
            input,
        })
        if (resp.data?.adminProductUpdate) {
            messageStore.fireToastMessage({
                message: successMessage || 'Product updated',
                type: 'success',
            })
        } else {
            const error = getErrorMessage(resp)
            messageStore.fireToastMessage({
                message: error.message || 'Failed to update product',
                type: 'error',
            })
        }
    }

    const onImageSubmit = (e: SubmitEvent) => {
        const form = e.target as HTMLFormElement
        const formData = new FormData(form)
        const file = formData.get('file') as File
        if (!file) return
        updatingImage.value = true
        saveProduct(
            {
                primaryImage: file,
            },
            'Product image updated',
        ).finally(() => {
            updatingImage.value = false
        })
    }

    const onProductSubmit = async (formData: ProductData) => {
        const categoryId = formData.categoryId
        if (categoryId) {
            delete formData.categoryId
        }
        if (!id.value) {
            if (!categoryId) return

            const input: ProductCreateInput = {
                ...formData,
                categories: [categoryId],
            }
            if (primaryImage.value) {
                input.primaryImage = primaryImage.value
            }
            if (!Object.keys(input).length) {
                return
            }
            const resp = await createProduct({ input })
            messageStore.fireGraphQLResult(resp, 'Product created successfully')
            if (resp.data?.adminProductCreate) {
                navigateTo({
                    path: `/dashboard/products/${resp.data.adminProductCreate.id}`,
                    replace: true,
                })
                resume()
            }
        } else {
            const input: ProductUpdateInput = {
                ...formData,
            }
            if (categoryId) {
                input.categories = [categoryId]
            }

            if (!Object.keys(input).length) {
                return
            }
            saveProduct(input)
        }
    }

    watch(
        () => route.params.slug,
        (slug) => {
            if (slug !== '_') {
                executeQuery({
                    variables: {
                        slug: slug as string,
                    },
                })
            }
        },
    )
</script>
<template>
    <div class="grid gap-x-8 grid-cols-2">
        <div>
            <div class="w-full aspect-square max-w-96">
                <FormsImageUploadForm
                    rounded
                    size="sm"
                    :image-src="data?.adminProduct?.primaryImage?.path"
                    :with-button="!!id"
                    :uploading="updatingImage"
                    @submit.prevent="onImageSubmit"
                    @update:image="primaryImage = $event"
                />
            </div>
            <ProductChecklist
                v-if="data?.adminProduct"
                class="max-w-96"
                :product="data?.adminProduct"
            />
        </div>
        <div>
            <div
                v-if="data?.adminProduct"
                class="form-field gap-2 label-primary"
            >
                <span>Product ID:</span>
                <div>
                    {{ data.adminProduct.id }}
                </div>
                <span>Product Link:</span>
                <a
                    class="link-primary"
                    :href="`/product/${data.adminProduct.slug}`"
                    target="_blank"
                >
                    /product/{{ data.adminProduct.slug }}
                </a>
            </div>
            <FormsProduct
                id="product-details-form"
                :product="data?.adminProduct"
                :fetching="fetching"
                @submit="onProductSubmit"
            />
            <div class="mt-4 text-end">
                <ButtonsBase
                    :loading="(updating && !updatingImage) || creating"
                    form="product-details-form"
                >
                    {{ data?.adminProduct ? 'Update' : 'Create' }} Product
                </ButtonsBase>
            </div>
            <FormsProductStocks
                v-if="data?.adminProduct"
                class="mt-4 border-t border-primary-300 dark:border-primary-600 pt-4"
                :product="data?.adminProduct"
            />
        </div>
    </div>
</template>
