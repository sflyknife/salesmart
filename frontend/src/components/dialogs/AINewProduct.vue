<script setup lang="ts">
    import { mdiCreationOutline } from '@mdi/js'
    import { ref } from 'vue'
    import { useAdminProductAiCreateMutation } from '~~/graphql/mutations/admin/product-ai-create.hook'
    import { AiModel } from '~~/graphql/types'

    const open = defineModel<boolean>()
    const input = ref('')
    const emit = defineEmits<{
        created: [id: number]
    }>()

    const { executeMutation, fetching } = useAdminProductAiCreateMutation()
    const messageStore = useMessageStore()

    const onSubmit = async () => {
        const resp = await executeMutation({
            input: {
                prompt: input.value,
                model: AiModel.Accurate,
            },
        })
        messageStore.fireGraphQLResult(resp, 'Product created')
        if (resp.data?.adminProductAICreate?.slug) {
            emit('created', resp.data.adminProductAICreate.id)
        }
    }
</script>
<template>
    <OverlaysDialog v-model="open" title="New Product" variant="ai">
        <h3 class="mb-4">
            Try out our AI to create a new product. Enter a description and we
            will generate it for you.
        </h3>
        <form id="ai-product-create" class="mb-4" @submit.prevent="onSubmit">
            <ControlsTextarea
                v-model="input"
                name="Search"
                placeholder="Try to describe the product with title, price, description, etc. No longer than 120 characters."
                class="rounded block w-full"
                rows="3"
                variant="secondary"
                :disabled="fetching"
            />
        </form>
        <template #buttons>
            <ButtonsBase variant="secondary" class="mr-2" @click="open = false"
                >Close</ButtonsBase
            >
            <ButtonsBase
                form="ai-product-create"
                variant="ai"
                type="submit"
                :loading="fetching"
            >
                <SvgIcon :icon="mdiCreationOutline" class="mr-2 inline-block" />
                Create
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
