<script setup lang="ts">
    import { mdiAlertCircle, mdiTextBoxCheckOutline } from '@mdi/js'
    import type { AdminProductFragment } from '~~/graphql/fragments/admin-product-fragment.hook'
    import { useAdminProductUpdateMutation } from '~~/graphql/mutations/admin/product-update.hook'
    const props = defineProps<{
        product: AdminProductFragment
    }>()

    const productLive = shallowRef(props.product.liveAt ? true : false)
    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()
    const { executeMutation: updateProduct } = useAdminProductUpdateMutation()

    const productStock = computed(() =>
        props.product.stocks.reduce((acc, stock) => acc + stock.quantity, 0),
    )

    const onStatusToggleClick = () => {
        const title = props.product.liveAt ? 'Draft Product' : 'Live Product'
        const message = `Are you sure you want to ${props.product.liveAt ? 'draft' : 'live'} this product?`

        confirmationStore.openConfirmation({
            title,
            content: message,
            actionText: props.product.liveAt ? 'Draft' : 'Live',
            variant: props.product.liveAt ? 'warning' : 'primary',
            callback: async (close) => {
                const shouldLive = !productLive.value
                confirmationStore.busy = true
                const resp = await updateProduct({
                    id: props.product.id,
                    input: {
                        live: shouldLive,
                    },
                }).finally(() => {
                    confirmationStore.busy = false
                })

                const success = messageStore.fireGraphQLResult(
                    resp,
                    `Product ${shouldLive ? 'live' : 'drafted'}`,
                )
                if (success) {
                    close()
                    productLive.value = shouldLive
                }
            },
        })
    }
</script>
<template>
    <div>
        <div class="flex justify-between mt-4">
            Status:
            <div class="flex items-center">
                <span
                    class="font-semibold mr-2"
                    :class="{
                        'label-primary': productLive,
                        'label-error': !productLive,
                    }"
                    >{{ productLive ? 'Live' : 'Draft' }}</span
                >
                <ButtonsToggle
                    :model-value="productLive"
                    rounded
                    :variant="productLive ? 'primary' : 'error'"
                    @update:model-value="onStatusToggleClick"
                />
            </div>
        </div>
        <div
            class="border-t border-t-primary-300 dark:border-t-primary-600 pt-2 mt-2 font-semibold text-xl mb-4"
        >
            Checklist
        </div>
        <dl
            class="grid grid-cols-[1fr,6rem] gap-1 [&>dd]:flex [&>dd]:justify-end text-sm items-center"
        >
            <dt>Title</dt>
            <dd>
                <SvgIcon
                    :icon="
                        product.title ? mdiTextBoxCheckOutline : mdiAlertCircle
                    "
                    :class="{
                        'label-primary': product.title,
                        'label-error': !product.title,
                    }"
                />
            </dd>
            <dt>Category</dt>
            <dd>
                <SvgIcon
                    :icon="
                        product.categories.length
                            ? mdiTextBoxCheckOutline
                            : mdiAlertCircle
                    "
                    :class="{
                        'label-primary': product.categories.length,
                        'label-error': !product.categories.length,
                    }"
                />
            </dd>
            <dt>Price</dt>
            <dd>
                <SvgIcon
                    :icon="
                        product.price ? mdiTextBoxCheckOutline : mdiAlertCircle
                    "
                    :class="{
                        'label-primary': product.price,
                        'label-error': !product.price,
                    }"
                />
            </dd>
            <template v-if="product.onSale">
                <dt>Sale Price</dt>
                <dd>
                    <SvgIcon
                        :icon="
                            product.salePrice
                                ? mdiTextBoxCheckOutline
                                : mdiAlertCircle
                        "
                        :class="{
                            'label-primary': product.salePrice,
                            'label-error': !product.salePrice,
                        }"
                    />
                </dd>
            </template>
            <dt>Description</dt>
            <dd>
                <SvgIcon
                    :icon="
                        product.description
                            ? mdiTextBoxCheckOutline
                            : mdiAlertCircle
                    "
                    :class="{
                        'label-primary': product.description,
                        'label-error': !product.description,
                    }"
                />
            </dd>
            <dt>Images</dt>
            <dd>
                <SvgIcon
                    :icon="
                        product.primaryImage
                            ? mdiTextBoxCheckOutline
                            : mdiAlertCircle
                    "
                    :class="{
                        'label-primary': product.primaryImage,
                        'label-error': !product.primaryImage,
                    }"
                />
            </dd>
            <dt>Stock</dt>
            <dd>
                <SvgIcon
                    :icon="
                        productStock ? mdiTextBoxCheckOutline : mdiAlertCircle
                    "
                    :class="{
                        'label-primary': productStock,
                        'label-error': !productStock,
                    }"
                />
            </dd>
        </dl>
    </div>
</template>
