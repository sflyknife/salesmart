<script setup lang="ts">
    import dayjs from 'dayjs'
    import { ref } from 'vue'
    import type { ProductFragment } from '~~/graphql/fragments/product-fragment.hook'
    import { useProductEnquiryQuery } from '~~/graphql/queries/product-enquiry.hook'

    const props = defineProps<{
        product: ProductFragment
    }>()

    type ProductEnquiryHistory = {
        text: string
        ai: boolean
        timestamp: number
    }
    const open = defineModel<boolean>()
    const enquiryHistory = useSessionStorage<ProductEnquiryHistory[]>(
        'enquiry-' + props.product.slug,
        [],
    )
    const questionTimestamp = ref(0)
    const messageStore = useMessageStore()

    const prompt = ref('')
    const input = computed(() => {
        return {
            slug: props.product.slug,
            enquiry: prompt.value,
        }
    })

    const { fetching, executeQuery, data } = useProductEnquiryQuery({
        variables: {
            input,
        },
        requestPolicy: 'network-only',
        pause: true,
    })

    const onSubmit = async () => {
        try {
            questionTimestamp.value = Date.now()
            await executeQuery()
        } catch (e) {
            messageStore.fireToastMessage({
                message:
                    'Sorry, we could not process your request, please try again later.',
                type: 'error',
            })
        }
    }

    watch(data, (d) => {
        if (!d) return
        const text =
            data.value?.productEnquiry.response ||
            data.value?.productEnquiry.error

        const question = {
            text: prompt.value,
            ai: false,
            timestamp: questionTimestamp.value,
        }
        const newHistory = [...enquiryHistory.value]

        if (text) {
            newHistory.unshift(question)

            prompt.value = ''
            newHistory.unshift({
                text,
                ai: true,
                timestamp: Date.now(),
            })
        } else {
            messageStore.fireToastMessage({
                message:
                    'Sorry, we could not process your request, please try again later.',
                type: 'error',
            })
        }
        enquiryHistory.value = newHistory.slice(0, 50)
    })
</script>
<template>
    <OverlaysDialog v-model="open" title="AI Virtual Assistant" variant="ai">
        <h3 class="mb-4">
            24/7 AI Customer Support for {{ props.product.title }}. You can ask
            anything about this product.
        </h3>
        <div
            v-if="enquiryHistory.length"
            class="max-h-[40dvh] overflow-x-hidden overflow-y-auto flex flex-col-reverse p-2 pane-secondary rounded mb-4"
        >
            <div
                v-for="enquiry in enquiryHistory"
                :key="enquiry.timestamp"
                class="max-w-[320px] w-fit p-2"
                :class="{
                    'text-right': !enquiry.ai,
                    'ml-auto': !enquiry.ai,
                }"
            >
                <p class="text-xs mb-1">
                    {{ dayjs(enquiry.timestamp).format('HH:mm:ss') }}
                </p>
                <div
                    class="shadow w-fit px-2 py-1 border rounded whitespace-pre-line"
                    :class="{
                        'pane-primary box-primary': !enquiry.ai,
                        'pane-ai box-ai': enquiry.ai,
                    }"
                >
                    {{ enquiry.text }}
                </div>
            </div>
        </div>
        <form id="ai-search" @submit.prevent="onSubmit">
            <ControlsTextarea
                v-model="prompt"
                name="Search"
                placeholder="Ask anything about this product, eg: What are the nutrition facts?"
                class="rounded block w-full"
                rows="3"
                variant="secondary"
                :disabled="fetching"
            />
        </form>
        <div class="mt-4 flex justify-between">
            <ButtonsBase variant="secondary" @click="open = false"
                >Close</ButtonsBase
            >
            <ButtonsBase
                form="ai-search"
                variant="ai"
                type="submit"
                :loading="fetching"
            >
                Submit
            </ButtonsBase>
        </div>
        <template #buttons>
            {{ null }}
        </template>
    </OverlaysDialog>
</template>
