<script setup lang="ts">
    import { useProductReviewCommentCreateMutation } from '~~/graphql/mutations/product/product-review-comment-create.hook'

    const props = defineProps<{
        slug: string
        reviewId: number
    }>()

    const emit = defineEmits<{
        submitting: [submitting: boolean]
        created: [id: number]
    }>()

    const { executeMutation } = useProductReviewCommentCreateMutation()
    const messageStore = useMessageStore()
    const onSubmit = async (e: Event) => {
        const form = e.target as HTMLFormElement
        const formData = new FormData(form)

        emit('submitting', true)
        const resp = await executeMutation({
            slug: props.slug,
            input: {
                reviewId: props.reviewId,
                content: formData.get('content') as string,
            },
        }).finally(() => {
            emit('submitting', false)
        })
        messageStore.fireGraphQLResult(resp, 'Product review comment created')
        if (resp.data?.productReviewCommentCreate?.id) {
            emit('created', resp.data.productReviewCommentCreate.id)
        }
    }
</script>
<template>
    <form name="product-reivew-form" @submit.prevent="onSubmit">
        <ControlsTextarea
            placeholder="Content"
            rows="3"
            name="content"
            required
            class="rounded w-full"
        />
    </form>
</template>
