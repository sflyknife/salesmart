<script setup lang="ts">
    import { mdiMinus, mdiPlus } from '@mdi/js'
    import { useProductQuery } from '~~/graphql/queries/product.hook'
    const route = useRoute()
    const slug = route.params.slug as string
    const { data } = await useProductQuery({
        variables: {
            slug: slug,
        },
        requestPolicy: 'cache-and-network',
    })
    if (!data.value?.product) {
        throw createError({
            statusCode: 404,
            message: 'Product not found',
        })
    }
    const { value, increase, decrease, canDecrease, canIncrease } =
        useQuantityInput(1, 1, 99)
</script>
<template>
    <div v-if="data?.product" class="pane h-full">
        <div class="container mx-auto">
            <div class="grid grid-cols-2 gap-x-16">
                <UploadedImage
                    :src="data.product.primaryImage?.path"
                    class="w-full aspect-square rounded-lg"
                />
                <div>
                    <h1 class="text-4xl py-8 label-primary font-semibold">
                        {{ data.product.title }}
                    </h1>
                    <p>
                        {{ data.product.description }}
                    </p>
                    <div>
                        <p
                            v-if="data.product.salePrice && data.product.onSale"
                            class="my-2"
                        >
                            <LabelsMoney
                                :value="data.product.salePrice"
                                class="label-primary font-semibold text-6xl"
                            />
                        </p>
                        <p
                            v-if="data.product.salePrice && data.product.onSale"
                            class="my-2 text-lg font-medium"
                        >
                            Was:
                            <LabelsMoney
                                :class="{
                                    'line-through':
                                        data.product.salePrice &&
                                        data.product.onSale,
                                }"
                                :value="data.product.price"
                            />
                            / Kg
                        </p>
                        <p class="text-primary font-medium text-lg mb-4">
                            In Stock
                        </p>
                        <p class="mb-4">
                            Ship to <u>Auckland</u> $4.99 By NZ Post (3 - 5
                            days)
                        </p>
                        <div>
                            <div class="grid grid-flow-col gap-[1px] w-fit">
                                <ButtonsIcon
                                    :icon="mdiMinus"
                                    :rounded="false"
                                    class="rounded-l"
                                    :disabled="!canDecrease"
                                    @click="decrease"
                                />
                                <ControlsInput
                                    v-model="value"
                                    type="number"
                                    class="w-12 text-center appearance-none"
                                    min="1"
                                />
                                <ButtonsIcon
                                    :icon="mdiPlus"
                                    :rounded="false"
                                    :disabled="!canIncrease"
                                    @click="increase"
                                />
                                <ButtonsBase :rounded="false" class="rounded-r">
                                    Add to Cart
                                </ButtonsBase>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
