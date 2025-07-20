<script setup lang="ts">
    import { mdiStar, mdiStarHalfFull } from '@mdi/js'
    import { ref, computed } from 'vue'
    import { useProductReviewsQuery } from '~~/graphql/queries/product-reviews.hook'
    const props = defineProps<{
        slug: string
    }>()
    const page = ref<number>(1)
    const perPage = 10
    const reviewModelOpen = ref(false)
    const submitting = ref(false)
    const userStore = useUserStore()

    const { data, fetching, executeQuery } = useProductReviewsQuery({
        variables: {
            slug: computed(() => props.slug),
            page: page,
            first: perPage,
        },
        requestPolicy: 'cache-and-network',
    })
    const overallRating = computed(() => {
        return data.value?.product?.reviewSummary.overall ?? 0
    })
</script>
<template>
    <div class="pb-32">
        <h3
            class="text-lg font-medium pane-primary p-2 mb-4 flex justify-between"
        >
            <span> Reviews </span>
            <ButtonsBase
                v-if="
                    !fetching &&
                    data?.product?.reviews.data.length &&
                    userStore.user
                "
                size="sm"
                @click="reviewModelOpen = true"
            >
                Write a review
            </ButtonsBase>
            <span v-else></span>
        </h3>
        <div class="md:grid md:grid-cols-4">
            <div class="md:pr-4 flex md:block justify-between w-full">
                <div class="pb-2">Overall Reviews</div>
                <div>
                    <div class="flex w-fit pb-4 items-center">
                        <SvgIcon
                            v-for="i in 5"
                            :key="'star-' + i"
                            :icon="
                                overallRating > i && overallRating < i + 1
                                    ? mdiStarHalfFull
                                    : mdiStar
                            "
                            class="mr-2"
                            size="lg"
                            :class="{
                                'text-yellow-500': overallRating >= i,
                                'text-gray-300': overallRating < i,
                            }"
                        />
                        <span class="text-lg font-medium"
                            >{{ overallRating.toFixed(1) }} ({{
                                data?.product?.reviewSummary.count
                            }})</span
                        >
                    </div>
                    <div
                        v-for="breakdown in data?.product?.reviewSummary
                            .breakdowns"
                        :key="breakdown.id"
                        class="flex w-fit my-1 text-nowrap"
                    >
                        {{ breakdown.rating }} stars:
                        <span
                            class="inline-block w-48 pane-secondary rounded mx-2 p-0.5 border box-secondary"
                        >
                            <span
                                :style="{
                                    width: overallRating
                                        ? `${((breakdown.count / (data?.product?.reviewSummary.count || 1)) * 100).toFixed(4)}%`
                                        : '0%',
                                }"
                                class="block bg-yellow-500 rounded h-full"
                            >
                            </span>
                        </span>
                        {{ breakdown.count }}
                    </div>
                </div>
            </div>
            <div class="md:col-span-3">
                <div
                    v-if="data?.product?.reviews.data.length === 0"
                    class="md:ml-32"
                >
                    <div class="mb-4 mt-4 md:mt-0">
                        No reviews yet, be the first to write one!
                    </div>
                    <div class="pane-primary p-4 rounded-lg">
                        <FormsProductReview
                            id="review-form"
                            :slug="props.slug"
                            @created="executeQuery()"
                            @submitting="submitting = $event"
                        />
                        <div class="flex justify-end">
                            <ButtonsBase
                                type="submit"
                                form="review-form"
                                class="mt-2"
                                :loading="submitting"
                            >
                                Submit
                            </ButtonsBase>
                        </div>
                    </div>
                </div>
                <div
                    v-for="review in data?.product?.reviews.data"
                    :key="review.id"
                    class="p-4 pane-secondary rounded-lg mb-2"
                >
                    <ProductReview
                        :review="review"
                        :slug="props.slug"
                        :product-title="data?.product?.title ?? ''"
                    />
                </div>
                <div
                    v-if="data?.product?.reviews.paginatorInfo.total"
                    class="mt-4 mb-12"
                >
                    <LayoutPagination
                        v-model:page="page"
                        class="w-fit mx-auto"
                        :total-pages="
                            data?.product?.reviews.paginatorInfo.lastPage ?? 0
                        "
                        :per-page="perPage"
                    />
                </div>
            </div>
        </div>
        <DialogsProductReview
            v-model="reviewModelOpen"
            :slug="props.slug"
            @created="executeQuery()"
        />
    </div>
</template>
