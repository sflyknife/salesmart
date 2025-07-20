<script setup lang="ts">
    import { useAdminCategoryQuery } from '~~/graphql/queries/admin/category.hook'
    import { useAiQuery } from '~~/graphql/queries/ai-query.hook'
    import type { CategoryCreateInput } from '~~/graphql/types'

    const props = defineProps<{
        categoryId: number | null
    }>()

    const { data, resume } = useAdminCategoryQuery({
        variables: {
            id: computed(() => props.categoryId ?? 0),
        },
        pause: computed(() => !props.categoryId),
        requestPolicy: 'cache-and-network',
    })

    const aiPrompt = shallowRef('')

    const {
        data: aiQueryData,
        fetching: aiFetching,
        resume: resumeAi,
    } = useAiQuery({
        variables: {
            prompt: aiPrompt,
            model: 'accurate',
        },
        requestPolicy: 'network-only',
        pause: computed(() => !aiPrompt.value),
    })
    const backupDescription = shallowRef('')

    const formData = reactive<CategoryCreateInput>({
        title: '',
        description: '',
        image: null,
    })

    const emit = defineEmits<{
        'submit:create': [CategoryCreateInput]
    }>()

    const onSubmit = (e: Event) => {
        const form = e.target as HTMLFormElement
        if (form.checkValidity()) {
            const formData = new FormData(form)
            emit('submit:create', {
                title: formData.get('title') as string,
                description: formData.get('description') as string,
                image: formData.get('image') as File,
            })
        }
    }

    const onAIClick = () => {
        backupDescription.value = formData.description
        let prompt =
            'Generate/refine a category description for a category named ' +
            formData.title
        if (formData.description) {
            prompt +=
                ' with the current description of >>>' + formData.description
        }

        prompt +=
            '<<<. The ideal length is 2-3 sentences. Only output a JSON string with format of {explanation: string, description: string, confidence: number}'

        aiPrompt.value = prompt
        resumeAi()
    }

    const aiObj = computed(() => {
        try {
            return JSON.parse(aiQueryData.value?.aiQuery?.response ?? '')
        } catch {
            return null
        }
    })
    const aiRevert = () => {
        formData.description = backupDescription.value
        backupDescription.value = ''
        aiPrompt.value = ''
        aiQueryData.value = undefined
    }

    watch(aiObj, (obj) => {
        if (obj) {
            formData.description = obj.description
        }
    })

    watch(
        () => props.categoryId,
        (id) => {
            if (id) {
                resume()
            }
        },
    )

    watch(data, (d) => {
        if (d?.adminCategory) {
            formData.title = d.adminCategory.title
            formData.description = d.adminCategory.description
        } else {
            if (!props.categoryId) {
                formData.title = ''
                formData.description = ''
            }
        }
    })
</script>
<template>
    <form name="category" @submit.prevent="onSubmit">
        <div class="form-field gap-y-2">
            <label for="category-name">Name:</label>
            <ControlsInput
                id="category-name"
                v-model="formData.title"
                name="title"
                class="rounded"
                placeholder="Category name, eg. Fruit"
            />
            <label for="category-description">Description:</label>
            <div>
                <WidgetsAIBar
                    :generated="
                        Boolean(
                            backupDescription && aiQueryData?.aiQuery?.response,
                        )
                    "
                    :ai-disabled="!formData.title || formData.title.length < 3"
                    :ai-loading="aiFetching"
                    size="sm"
                    class="mb-2"
                    @ai-click="onAIClick"
                    @ai-revert="aiRevert"
                />
                <ControlsTextarea
                    id="category-description"
                    v-model="formData.description"
                    name="description"
                    class="rounded min-w-96 text-sm"
                    :rows="aiObj ? 6 : 4"
                    placeholder="Category description, eg. This is a category for..."
                    :variant="aiObj ? 'ai' : 'primary'"
                />
            </div>
            <div>Image:</div>
            <label class="w-full justify-self-end text-nowrap">
                <ControlsFile
                    class="rounded file:rounded w-full"
                    name="image"
                    file-type="image"
                />
            </label>
        </div>
    </form>
</template>
