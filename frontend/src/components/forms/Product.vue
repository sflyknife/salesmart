<script setup lang="ts">
    import { mdiCreationOutline, mdiUndo } from '@mdi/js'
    import type { AdminProductFragment } from '~~/graphql/fragments/admin-product-fragment.hook'
    import { useAiQuery } from '~~/graphql/queries/ai-query.hook'

    export interface ProductData {
        title: string
        description: string
        price: number
        salePrice?: number | null
        onSale: boolean
        categoryId?: number
    }
    const initialData = {
        title: '',
        description: '',
        price: 0,
        salePrice: null,
        onSale: false,
    }
    const props = defineProps<{
        product?: AdminProductFragment | null
    }>()

    const emit = defineEmits<{
        submit: [ProductData]
    }>()

    const formData = reactive<ProductData>(initialData)
    const aiPrompt = shallowRef('')
    const backupDescription = ref('')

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

    const onAIClick = () => {
        backupDescription.value = formData.description
        aiPrompt.value = `Generate a product description for "${formData.title}" in New Zealand English, `

        if (formData.description) {
            aiPrompt.value += ` with the current description of >>> ${formData.description.slice(0, 500)}`
        }

        if (formData.price) {
            aiPrompt.value += ` and a price of ${formatCurrency(formData.price)}`
        }

        if (formData.salePrice) {
            aiPrompt.value += ` and a sale price of ${formatCurrency(formData.salePrice)} cents`
        }

        aiPrompt.value +=
            '<<<; the ideal length is 3 paragraph, separate each line. Only output a JSON string with for format of {explanation: string, description: string, confidence: number}'

        resume()
        console.log('ai clicked')
    }

    watch(aiDataObject, (aiData) => {
        if (aiData) {
            formData.description = aiData.description
        }
    })

    const aiRevert = () => {
        formData.description = backupDescription.value
        backupDescription.value = ''
        aiPromptData.value = undefined
        aiPrompt.value = ''
    }

    const onSubmit = () => {
        emit('submit', { ...formData })
    }

    const isAIContent = computed(() => {
        return Boolean(aiDataObject.value?.description === formData.description)
    })

    watch(
        () => props.product,
        (product) => {
            if (product) {
                formData.title = product.title
                formData.description = product.description
                formData.price = product.price
                formData.salePrice = product.salePrice
                formData.onSale = product.onSale
                formData.categoryId = product.categories[0]?.id
                aiPrompt.value = ''
                if (aiPromptData) {
                    aiPromptData.value = undefined
                }
            }
        },
        { immediate: true },
    )
</script>
<template>
    <form class="form-field gap-y-2" @submit.prevent="onSubmit">
        <label class="label-primary" for="title">Title:</label>
        <ControlsInput
            id="title"
            v-model="formData.title"
            class="rounded"
            name="title"
        />
        <label class="label-primary" for="category">Category:</label>
        <ControlsCategorySelect v-model="formData.categoryId" class="rounded" />
        <label class="label-primary" for="price">Price:</label>
        <ControlsMoneyInput
            id="price"
            v-model="formData.price"
            name="price"
            class="rounded"
            placeholder="Product price, eg. 10.99"
        />
        <label class="label-primary" for="sale-price">Sale Price:</label>
        <ControlsMoneyInput
            id="sale-price"
            v-model="formData.salePrice"
            name="salePrice"
            class="rounded"
            placeholder="Sale price, leave empty if not applicable"
        />
        <label class="label-primary" for="on-sale">On Sale</label>
        <div>
            <ControlsCheckbox
                id="on-sale"
                v-model="formData.onSale"
                type="checkbox"
                name="onSale"
            />
        </div>
        <div class="col-span-2">
            <div class="mb-2 flex justify-between">
                <label class="label-primary" for="description"
                    >Description</label
                >
                <div>
                    <ButtonsIcon
                        v-if="isAIContent"
                        type="button"
                        :icon="mdiUndo"
                        variant="primary"
                        class="mr-2"
                        @click="aiRevert"
                    />

                    <ButtonsIcon
                        type="button"
                        :icon="mdiCreationOutline"
                        variant="ai"
                        :disabled="!product?.title"
                        :loading="aiLoading"
                        @click="onAIClick"
                    />
                </div>
            </div>
            <div class="col-span-2">
                <TransitionsSlideUp>
                    <div
                        v-if="aiDataObject?.explanation"
                        class="overflow-hidden pb-4 label-ai max-w-[500px] text-xs"
                    >
                        <p>{{ aiDataObject?.explanation }}</p>
                        <p>
                            Content relevance:
                            {{
                                aiDataObject?.confidence
                                    ? `${aiDataObject.confidence * 100}%`
                                    : 'N/A'
                            }}
                        </p>
                        <p
                            v-if="
                                aiDataObject?.confidence &&
                                aiDataObject.confidence < 0.5
                            "
                        >
                            The content seemed to be not relevant. Try to write
                            some and use AI to improve it again
                        </p>
                    </div>
                </TransitionsSlideUp>
            </div>
            <ControlsTextarea
                id="description"
                v-model="formData.description"
                name="description"
                rows="8"
                class="rounded w-full text-sm"
                placeholder="Product description, eg. This is a product for..."
                :variant="isAIContent ? 'ai' : 'primary'"
                :class="{
                    'min-h-[150px] whitespace-pre-line': isAIContent,
                }"
            />
        </div>
    </form>
</template>
