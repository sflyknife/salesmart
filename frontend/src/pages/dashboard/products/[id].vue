<script setup lang="ts">
    import { useAdminProductUpdateMutation } from '~~/graphql/queries/admin/product-update.hook'
    import { useAdminProductQuery } from '~~/graphql/queries/admin/product.hook'
    import type { ProductUpdateInput } from '~~/graphql/types'

    const route = useRoute()
    const id = route.params.id as string
    const messageStore = useMessageStore()
    const updatingImage = ref(false)
    const primaryImage = shallowRef<File | null>(null)

    const { data, fetching, executeQuery } = useAdminProductQuery({
        variables: {
            id: Number(id),
        },
        pause: isNaN(Number(id)),
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: updateProduct, fetching: uploading } =
        useAdminProductUpdateMutation()

    const saveProduct = async (
        input: ProductUpdateInput,
        successMessage?: string,
    ) => {
        const resp = await updateProduct({
            id: Number(id),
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
    const onProductSubmit = (e: SubmitEvent) => {
        const form = e.target as HTMLFormElement
        const formData = new FormData(form)
        const input: ProductUpdateInput = {}
        console.log(formData)
        if (primaryImage.value) {
            input.primaryImage = primaryImage.value
        }
        if (formData.get('title')) {
            input.title = formData.get('title') as string
        }
        if (formData.get('description')) {
            input.description = formData.get('description') as string
        }
        if (formData.get('price')) {
            input.price = Math.floor(Number(formData.get('price')) * 100)
        }
        if (formData.get('salePrice')) {
            input.salePrice = Math.floor(
                Number(formData.get('salePrice')) * 100,
            )
        }
        input.onSale = Boolean(formData.get('onSale'))
        if (!Object.keys(input).length) {
            return
        }
        saveProduct(input)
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
                    :image-src="data?.adminProduct?.primaryImage?.path"
                    :with-button="Boolean(id)"
                    :uploading="updatingImage"
                    @submit.prevent="onImageSubmit"
                    @update:image="primaryImage = $event"
                />
            </div>
        </div>
        <div>
            <FormsProduct
                id="product-details-form"
                :product="data?.adminProduct"
                :fetching="fetching"
                @submit.prevent="onProductSubmit"
            />
            <div class="mt-4 text-end">
                <ButtonsBase
                    :loading="uploading && !updatingImage"
                    form="product-details-form"
                >
                    {{ data?.adminProduct ? 'Update' : 'Create' }} Product
                </ButtonsBase>
            </div>
        </div>
    </div>
</template>
