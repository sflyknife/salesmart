<script setup lang="ts">
    import { ref } from 'vue'
    import { useAiQuery } from '~~/graphql/queries/ai-query.hook'
    const props = defineProps<{
        defaultPrompt: string
    }>()
    const open = defineModel<boolean>()
    const prompt = ref(props.defaultPrompt)
    const input = ref('')
    const { data, fetching } = useAiQuery({
        variables: {
            prompt,
        },
        requestPolicy: 'network-only',
        pause() {
            return !open.value || !prompt.value
        },
    })
    const onSubmit = () => {
        prompt.value = input.value
    }
    watch(
        () => props.defaultPrompt,
        (p) => {
            input.value = p
            prompt.value = p
        },
    )
</script>
<template>
    <OverlaysDialog v-model="open" title="AI Search" variant="ai">
        <h3 class="mb-4">
            Try our AI search to find the product you are looking for
        </h3>
        <form id="ai-search" @submit.prevent="onSubmit">
            <ControlsTextarea
                v-model="input"
                name="Search"
                placeholder="Search"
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
                class="button-secondary px-4 y-2 rounded-r-lg"
                type="submit"
                :loading="fetching"
            >
                Search
            </ButtonsBase>
        </div>
        <TransitionsCollapsibleGroup>
            <div v-if="data?.aiQuery" class="pt-4">
                <div
                    class="max-w-[500px] overflow-x-hidden overflow-y-auto max-h-96 text-sm whitespace-pre-line pane-secondary p-2 rounded"
                >
                    {{ data?.aiQuery.response }}
                </div>
            </div>
        </TransitionsCollapsibleGroup>
        <template #buttons>
            {{ null }}
        </template>
    </OverlaysDialog>
</template>
