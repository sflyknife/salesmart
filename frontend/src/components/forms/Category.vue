<script setup lang="ts">
    import type { CategoryCreateInput } from '~~/graphql/types'
    defineProps<{
        categoryId: number | null
    }>()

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
</script>
<template>
    <form name="category" @submit.prevent="onSubmit">
        <div class="form-field gap-y-2">
            <label for="category-name">Name:</label>
            <ControlsInput
                id="category-name"
                name="title"
                class="rounded"
                placeholder="Category name, eg. Fruit"
            />
            <label for="category-description">Description:</label>
            <ControlsTextarea
                id="category-description"
                name="description"
                class="rounded min-w-96 text-sm"
                rows="4"
                placeholder="Category description, eg. This is a category for..."
            />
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
