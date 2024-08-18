<script setup lang="ts">
    import { useAdminProductQuery } from '~~/graphql/queries/admin/product.hook'

    const route = useRoute()
    const id = route.params.id as string

    const { data, fetching, executeQuery } = useAdminProductQuery({
        variables: {
            id: Number(id),
        },
        pause: isNaN(Number(id)),
    })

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
                <UploadedImage
                    class="w-full h-full flex items-center pane-secondary rounded text-6xl"
                    placeholder-size="fit"
                    :src="data?.adminProduct?.primaryImage?.path"
                />
            </div>
        </div>
        <div>
            <FormsProduct :product="data?.adminProduct" :fetching="fetching" />
            <div class="mt-4 text-end">
                <ButtonsBase>
                    {{ data?.adminProduct ? 'Update' : 'Create' }} Product
                </ButtonsBase>
            </div>
        </div>
    </div>
</template>
