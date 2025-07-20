<script setup lang="ts">
    defineProps<{
        slug: string
    }>()
    const emit = defineEmits<{
        created: [id: number]
    }>()

    const open = defineModel<boolean>()
    const submitting = ref(false)
    const onCreated = (id: number) => {
        emit('created', id)
        open.value = false
    }
</script>
<template>
    <OverlaysDialog v-model="open" title="Product Reviews">
        <FormsProductReview
            id="review-form"
            :slug="slug"
            class="w-[50dvw] max-w-[30rem]"
            @submitting="submitting = $event"
            @created="onCreated"
        />
        <template #buttons="{ close }">
            <ButtonsBase variant="secondary" @click="close">Close</ButtonsBase>
            <ButtonsBase
                type="submit"
                form="review-form"
                :loading="submitting"
                class="ml-2"
                >Submit</ButtonsBase
            >
        </template>
    </OverlaysDialog>
</template>
