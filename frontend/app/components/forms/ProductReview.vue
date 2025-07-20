<script setup lang="ts">
    import { mdiStar } from '@mdi/js'
    import { useProductReviewCreateMutation } from '~~/graphql/mutations/product/product-review-create.hook'

    const props = defineProps<{
        slug: string
    }>()
    const emit = defineEmits<{
        created: [id: number]
        submitting: [submitting: boolean]
    }>()
    const rating = ref(5)
    const draftRating = ref(rating.value)
    const { executeMutation } = useProductReviewCreateMutation()

    const messageStore = useMessageStore()

    const onSubmit = async (e: Event) => {
        const form = e.target as HTMLFormElement
        const formData = new FormData(form)
        emit('submitting', true)
        const resp = await executeMutation({
            slug: props.slug,
            input: {
                title: formData.get('title') as string,
                content: formData.get('content') as string,
                rating: rating.value,
            },
        }).finally(() => {
            emit('submitting', false)
        })
        messageStore.fireGraphQLResult(resp, 'Product review created')
        if (resp.data?.productReviewCreate?.id) {
            emit('created', resp.data.productReviewCreate.id)
        }
    }
</script>
<template>
    <form name="product-reivew-form" @submit.prevent="onSubmit">
        <div class="form-field gap-2 start">
            <label for="title">Title</label>
            <ControlsInput
                id="title"
                required
                type="text"
                placeholder="Title"
                name="title"
                class="rounded"
            />
            <label>Rating</label>
            <div
                class="w-fit grid grid-cols-5 gap-x-1"
                @mouseleave="draftRating = rating"
            >
                <SvgIcon
                    v-for="i in 5"
                    :key="i"
                    :icon="mdiStar"
                    class="cursor-pointer transition-colors"
                    :class="{
                        'text-yellow-500': i <= draftRating,
                        'text-gray-300': i > draftRating,
                    }"
                    @mouseenter="draftRating = i"
                    @click="rating = i"
                />
            </div>
            <label for="content" class="align-self-start">Content</label>
            <ControlsTextarea
                id="content"
                placeholder="Content"
                rows="5"
                name="content"
                required
                class="rounded"
            />
        </div>
    </form>
</template>
