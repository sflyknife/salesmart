<script setup lang="ts">
    import type { ProductListFragment } from '~~/graphql/fragments/product-list-fragment.hook'

    const props = defineProps<{
        product: ProductListFragment
        variant?: 'primary' | 'secondary' | 'ai'
    }>()

    const priceVariant = computed(() => {
        return props.variant === 'secondary' ? 'warning' : props.variant
    })
</script>
<template>
    <div
        class="group relative rounded lg:rounded-lg shadow-lg transform hover:scale-105 transition-transform overflow-hidden"
        :class="{
            'bg-primary-50 dark:bg-primary-900':
                variant === 'primary' || !variant,
            'bg-secondary-50 dark:bg-secondary-900': variant === 'secondary',
            'bg-ai-50 dark:bg-ai-900': variant === 'ai',
        }"
    >
        <NuxtLink
            :to="`/product/${product.slug}`"
            class="block h-full relative"
        >
            <div
                v-if="product.salePrice && product.onSale"
                class="absolute top-0 left-0 bg-orange-500 text-white text-sm lg:text-xl font-semibold px-1.5 py-0.5 lg:px-2 lg:py-1 rounded-br rounded-tl lg:rounded-br-lg lg:rounded-tl-lg drop-shadow"
            >
                Sale
            </div>
            <div class="md:aspect-[16/9] aspect-[4/3]">
                <UploadedImage
                    :src="product.primaryImage?.path"
                    alt="Product Image"
                    object-fit="cover"
                />
            </div>
            <div class="p-2 lg:px-4 lg:pb-4 lg:pt-2.5">
                <h3
                    class="md:text-xl font-bold mb-2"
                    :class="{
                        'text-primary-500 dark:text-primary-300':
                            variant === 'primary' || !variant,
                        'text-secondary-500 dark:text-secondary-300':
                            variant === 'secondary',
                        'text-ai-500 dark:text-ai-300': variant === 'ai',
                    }"
                >
                    {{ product.title }}
                </h3>
                <p
                    class="text-nowrap overflow-hidden text-ellipsis label-secondary text-sm md:text-base"
                    :class="{
                        'text-primary-400 dark:text-primary-600':
                            variant === 'primary' || !variant,
                        'text-secondary-400 dark:text-secondary-600':
                            variant === 'secondary',
                        'text-ai-400 dark:text-ai-600': variant === 'ai',
                    }"
                >
                    {{ product.description }}
                </p>
                <p class="text-right label-secondary">
                    <template v-if="product.salePrice && product.onSale">
                        <span
                            class="hidden md:inline"
                            :class="{
                                'label-primary':
                                    priceVariant === 'primary' || !priceVariant,
                                'text-orange-500': priceVariant === 'warning',
                                'label-ai': priceVariant === 'ai',
                            }"
                        >
                            Now
                        </span>
                        <LabelsMoney
                            v-if="product.salePrice && product.onSale"
                            :variant="priceVariant || 'primary'"
                            class="font-semibold text-xl lg:text-2xl"
                            :value="product.salePrice"
                        />
                        &nbsp;<span class="hidden md:inline">was</span>
                    </template>
                    <LabelsMoney
                        :value="product.price"
                        :variant="
                            Boolean(!product.salePrice || !product.onSale)
                                ? (priceVariant ?? 'primary')
                                : undefined
                        "
                        :class="{
                            'line-through font-medium':
                                product.salePrice && product.onSale,
                            'lg:text-2xl text-xl font-semibold':
                                !product.salePrice || !product.onSale,
                        }"
                    />
                </p>
            </div>
        </NuxtLink>
    </div>
</template>
