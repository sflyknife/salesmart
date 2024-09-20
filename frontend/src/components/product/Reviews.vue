<script setup lang="ts">
    import { mdiStar, mdiStarHalfFull } from '@mdi/js'
    import dayjs from 'dayjs'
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
        <div class="flex justify-between">
            <div class="pr-4">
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
                        class="flex w-fit my-1"
                    >
                        {{ breakdown.rating }} stars:
                        <span
                            class="inline-block w-48 pane-secondary rounded mx-2 p-0.5 border box-secondary"
                        >
                            <span
                                :style="{
                                    width: overallRating
                                        ? `${((breakdown.count / overallRating) * 100).toFixed(4)}%`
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
            <div class="grow">
                <div
                    v-if="data?.product?.reviews.data.length === 0"
                    class="ml-32"
                >
                    <div class="mb-4">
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
                    <div class="grid grid-cols-4 gap-x-4">
                        <div class="flex">
                            <UploadedImage
                                :src="review.user.profile.image?.path"
                                :alt="`Profile image of ${review.user.firstName} ${review.user.lastName}`"
                                class="w-16 h-16 block"
                                rounded
                            />
                            <div class="ml-4">
                                <p>
                                    {{ review.user.firstName }}
                                    {{ review.user.lastName }}
                                </p>
                                <p>
                                    {{ dayjs(review.createdAt).format('lll') }}
                                </p>
                            </div>
                        </div>
                        <div class="col-span-3">
                            <div class="mb-1">
                                <div class="grid grid-cols-5 gap-x-1 w-fit">
                                    <SvgIcon
                                        v-for="i in 5"
                                        :key="'star-' + i"
                                        :icon="mdiStar"
                                        :class="{
                                            'text-yellow-500':
                                                i <= review.rating,
                                            'text-gray-300': i > review.rating,
                                        }"
                                    />
                                </div>
                                <h5 class="font-medium">
                                    {{ review.title }}
                                </h5>
                            </div>
                            <div>
                                {{ review.content }}
                            </div>
                            <div
                                v-if="review.comments.data.length"
                                class="pt-4 mt-4 border-t"
                            >
                                <div
                                    v-for="comment in review.comments.data"
                                    :key="comment.id"
                                    class="p-2"
                                >
                                    <div class="grid grid-cols-4 gap-x-4">
                                        <div class="col-span-3">
                                            {{ comment.content }}
                                        </div>
                                        <div class="flex text-right ml-auto">
                                            <div class="mr-4">
                                                <p>
                                                    {{ comment.user.firstName }}
                                                    {{ comment.user.lastName }}
                                                </p>
                                                <p>
                                                    {{
                                                        dayjs(
                                                            comment.createdAt,
                                                        ).format('lll')
                                                    }}
                                                </p>
                                            </div>
                                            <UploadedImage
                                                :src="
                                                    comment.user.profile.image
                                                        ?.path
                                                "
                                                :alt="`Profile image of ${comment.user.firstName} ${comment.user.lastName}`"
                                                class="w-12 h-12 block"
                                                rounded
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
