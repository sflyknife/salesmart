<script setup lang="ts">
    import { mdiCreationOutline, mdiUndo } from '@mdi/js'
    import { useProductReviewCommentCreateMutation } from '~~/graphql/mutations/product/product-review-comment-create.hook'
    import { useAiQuery } from '~~/graphql/queries/ai-query.hook'

    const props = defineProps<{
        slug: string
        reviewId: number
        reviewContent: string
        productTitle: string
    }>()

    const emit = defineEmits<{
        submitting: [submitting: boolean]
        created: [id: number]
    }>()
    const aiPrompt = shallowRef('')
    const backupDescription = ref('')
    const content = ref('')

    const {
        fetching: aiLoading,
        data: aiPromptData,
        resume,
    } = useAiQuery({
        variables: {
            prompt: aiPrompt,
            model: 'accurate',
        },
        requestPolicy: 'network-only',
        pause: computed(() => !aiPrompt.value),
    })

    const aiDataObject = computed(() => {
        const response = aiPromptData.value?.aiQuery.response
        console.log(response)
        if (!response) {
            // Show error
            return null
        }
        const obj = JSON.parse(response) as {
            explanation: string
            description: string
            confidence: number
        }
        return obj
    })

    const loadAISuggest = () => {
        backupDescription.value = content.value
        aiPrompt.value = `Generate/improve a reply to a product review of "${props.productTitle}" in New Zealand English, `
        aiPrompt.value += `with the review content of >>> ${props.reviewContent.slice(0, 500)} <<<`
        if (content.value) {
            aiPrompt.value += ` and the current reply is >>> ${content.value.slice(0, 500)} <<<`
        }
        aiPrompt.value +=
            'The ideal length is 1 paragraph, separate each line. Only output a JSON string with for format of {explanation: string, description: string, confidence: number}'

        resume()
        console.log('ai clicked')
    }

    watch(aiDataObject, (aiData) => {
        if (aiData) {
            content.value = aiData.description
        }
    })

    const aiRevert = () => {
        content.value = backupDescription.value
        backupDescription.value = ''
        aiPromptData.value = undefined
        aiPrompt.value = ''
    }

    const isAIContent = computed(() => {
        return Boolean(aiDataObject.value?.description === content.value)
    })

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
        <div class="text-right mb-2">
            <ButtonsIcon
                v-if="isAIContent"
                :icon="mdiUndo"
                class="mr-1"
                size="sm"
                @click="aiRevert"
            />
            <ButtonsIcon
                :icon="mdiCreationOutline"
                variant="ai"
                :loading="aiLoading"
                size="sm"
                @click="loadAISuggest"
            />
        </div>
        <ControlsTextarea
            v-model="content"
            placeholder="Content"
            :rows="isAIContent ? 5 : 3"
            name="content"
            required
            class="rounded w-full text-sm"
            :variant="isAIContent ? 'ai' : 'secondary'"
        />
    </form>
</template>
