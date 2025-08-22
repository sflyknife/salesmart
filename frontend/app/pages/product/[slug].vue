<script setup lang="ts">
    import { mdiChatQuestion, mdiMinus, mdiPlus, mdiSaleOutline } from '@mdi/js'
    import { useProductQuery } from '~~/graphql/queries/product.hook'
    const route = useRoute()
    const slug = route.params.slug as string
    const containerRef = ref<HTMLElement | null>(null)
    const { ssrContext } = useNuxtApp()

    const shoppingCartStore = useShoppingCartStore()
    const messageStore = useMessageStore()

    const { data } = await useProductQuery({
        variables: {
            slug: slug,
        },
        requestPolicy: 'cache-and-network',
    })
    const enquiryModalOpen = ref(false)

    const getAssetUrl = useGetAssetUrl()

    if (!data.value?.product) {
        throw createError({
            statusCode: 404,
            message: 'Product not found',
        })
    }
    useHead({
        title: data.value.product.title,
        meta: [
            {
                name: 'description',
                content: data.value.product.metaDescription,
            },
            {
                name: 'keywords',
                content: data.value.product.tags.map((t) => t.title).join(', '),
            },
            {
                property: 'og:title',
                content: data.value.product.title,
            },
            {
                property: 'og:description',
                content: data.value.product.metaDescription,
            },
            {
                property: 'og:image',
                content: data.value.product.primaryImage?.path
                    ? getAssetUrl.value(data.value.product.primaryImage.path)
                    : '',
            },
        ],
    })

    const primaryCategory = computed(() => {
        return data.value?.product?.categories[0]
    })
    const { value, increase, decrease, canDecrease, canIncrease } =
        useQuantityInput(1, 1, 99)
    const onSale = computed(() => {
        return data.value?.product?.salePrice && data.value?.product?.onSale
    })
    const addToCart = () => {
        shoppingCartStore.addItem(data.value!.product!.slug, value.value)
        messageStore.fireToastMessage({
            message: `${value.value} x ${data.value!.product!.title} added to cart`,
            type: 'success',
        })
    }
    watch(
        () => [slug, containerRef.value, ssrContext] as const,
        ([slug, container, ssrContext], _) => {
            if (slug && !ssrContext && container) {
                container.scrollTo({
                    top: 0,
                    behavior: 'smooth',
                })
            }
        },
        {
            immediate: true,
            flush: 'post',
        },
    )
</script>
<template>
    <div v-if="data?.product" ref="containerRef" class="pane h-full">
        <div class="container mx-auto">
            <div class="py-2">
                <NuxtLink class="link-primary underline" to="/"
                    >Sale Smart</NuxtLink
                >
                /
                <NuxtLink class="link-primary underline" to="/products"
                    >Products</NuxtLink
                >
                <template v-if="primaryCategory">
                    /
                    <NuxtLink
                        class="link-primary underline"
                        :to="`/category/${primaryCategory.slug}`"
                        >{{ primaryCategory.title }}</NuxtLink
                    >
                </template>
                /
                <span class="text-primary">{{ data.product.title }}</span>
            </div>
            <div class="grid md:grid-cols-2 gap-x-16">
                <UploadedImage
                    :src="data.product.primaryImage?.path"
                    class="w-full md:aspect-square rounded-lg"
                />
                <div>
                    <h1
                        class="text-4xl py-8 font-semibold"
                        :class="{
                            'text-orange-500': onSale,
                            'label-primary': !onSale,
                        }"
                    >
                        <SvgIcon
                            v-if="onSale"
                            :icon="mdiSaleOutline"
                            class="inline-block"
                            size="fit"
                        />
                        {{ data.product.title }}
                    </h1>
                    <p>
                        {{ data.product.description }}
                    </p>
                    <div class="flex flex-col md:block items-end">
                        <p class="my-4 md:my-8">
                            <LabelsMoney
                                :value="
                                    onSale
                                        ? data.product.salePrice
                                        : data.product.price
                                "
                                class="font-semibold text-2xl md:text-6xl"
                                :class="{
                                    'text-orange-500 hover:scale-150 block w-fit transition-transform hover:drop-shadow-lg':
                                        onSale,
                                    'label-primary': !onSale,
                                }"
                            />
                        </p>
                        <p v-if="onSale" class="my-4 md:my-8text font-medium">
                            Was:
                            <LabelsMoney
                                class="label-primary"
                                :class="{
                                    'line-through': onSale,
                                }"
                                :value="data.product.price"
                            />
                            / Kg
                        </p>
                        <p
                            class="text-primary font-medium text-lg mb-2 md:mb-4"
                        >
                            In Stock
                        </p>
                        <p class="mb-2 md:mb-4">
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
                                <ButtonsBase
                                    :rounded="false"
                                    @click="addToCart"
                                >
                                    Add to Cart
                                </ButtonsBase>
                                <ButtonsIcon
                                    variant="ai"
                                    :rounded="false"
                                    class="rounded-r"
                                    :icon="mdiChatQuestion"
                                    tooltip="Your virtual assistant is here to help you with any questions you have about this product."
                                    @click="enquiryModalOpen = true"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="primaryCategory" class="mb-8">
                <ClientOnly>
                    <ProductSameCategory
                        :exclude-product-slug="data.product.slug"
                        :category-slug="primaryCategory.slug"
                        :count="4"
                    />
                </ClientOnly>
            </div>
            <ClientOnly>
                <ProductReviews :slug="data.product.slug" />
                <DialogsAIProductEnquiry
                    v-model="enquiryModalOpen"
                    :product="data.product"
                />
            </ClientOnly>
        </div>
    </div>
</template>
