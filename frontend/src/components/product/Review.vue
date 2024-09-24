<script setup lang="ts">
    import dayjs from 'dayjs'

    defineProps<{
        slug: string
        review: {
            id: number
            title: string
            content: string
            rating: number
            createdAt: number
            user: {
                id: number
                firstName: string
                lastName: string
                profile: {
                    image?: null | {
                        path: string
                    }
                }
            }
            comments: {
                data: {
                    id: number
                    content: string
                    createdAt: number
                    user: {
                        id: number
                        firstName: string
                        lastName: string
                        profile: {
                            image?: null | {
                                path: string
                            }
                        }
                    }
                }[]
            }
        }
    }>()
    const userStore = useUserStore()
    const formVisible = ref(false)
    const submitting = ref(false)
</script>
<template>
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
                <WidgetsRating :rating="review.rating" />
                <h5 class="font-medium">
                    {{ review.title }}
                </h5>
            </div>
            <div>
                {{ review.content }}
            </div>
            <div v-if="review.comments.data.length" class="pt-4 mt-4 border-t">
                <div
                    v-for="comment in review.comments.data"
                    :key="comment.id"
                    class="not:last:mb-2"
                >
                    <div class="grid grid-cols-4 gap-x-4">
                        <div class="col-span-3 italic">
                            {{ comment.content }}
                        </div>
                        <div class="flex text-right ml-auto">
                            <div class="mr-4 text-sm">
                                <p>
                                    {{ comment.user.firstName }}
                                    {{ comment.user.lastName }}
                                </p>
                                <p class="text-nowrap">
                                    {{ dayjs(comment.createdAt).format('lll') }}
                                </p>
                            </div>
                            <UploadedImage
                                :src="comment.user.profile.image?.path"
                                :alt="`Profile image of ${comment.user.firstName} ${comment.user.lastName}`"
                                class="w-12 h-12 block"
                                rounded
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="userStore.user?.role.key === 'admin'" class="mt-4">
                <TransitionGroup
                    enter-from-class="opacity-0 grid grid-rows-[0fr] transition-all overflow-hidden"
                    enter-to-class="opacity-100 grid grid-rows-[1fr] transition-all overflow-hidden"
                    leave-from-class="opacity-100 grid grid-rows-[1fr] transition-all overflow-hidden"
                    leave-to-class="opacity-0 grid grid-rows-[0fr] transition-all overflow-hidden"
                >
                    <div v-if="!formVisible" class="text-right">
                        <div class="overflow-hidden">
                            <a
                                class="link link-primary hover:underline cursor-pointer"
                                @click="formVisible = true"
                                >Add reply</a
                            >
                        </div>
                    </div>
                    <div v-if="formVisible" class="pt-2 ml-auto w-2/3">
                        <div class="overflow-hidden">
                            <FormsProductReviewComment
                                id="product-review-comment-form"
                                :slug="slug"
                                :review-id="review.id"
                                @submitting="submitting = $event"
                                @created="formVisible = false"
                            />
                            <div class="flex items-center justify-end mt-2">
                                <ButtonsBase
                                    variant="secondary"
                                    size="sm"
                                    class="mr-2"
                                    @click="formVisible = false"
                                    >Cancel</ButtonsBase
                                >

                                <ButtonsBase
                                    form="product-review-comment-form"
                                    size="sm"
                                    type="submit"
                                    :loading="submitting"
                                    >Submit</ButtonsBase
                                >
                            </div>
                        </div>
                    </div>
                </TransitionGroup>
            </div>
        </div>
    </div>
</template>
