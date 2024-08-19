<script setup lang="ts">
    defineProps<{
        buttonText: string
        buttonVariant?: 'primary' | 'secondary' | 'ai' | 'danger' | 'warning'
        busy?: boolean
        title: string
    }>()
    const open = defineModel<boolean>()
    defineEmits<{
        action: []
    }>()
</script>
<template>
    <OverlaysDialog v-model="open" :title="title">
        <template #buttons>
            <ButtonsBase
                variant="secondary"
                class="mr-2"
                :disabled="busy"
                @click="open = false"
            >
                Cancel
            </ButtonsBase>
            <ButtonsBase
                :variant="buttonVariant"
                :loading="busy"
                @click="$emit('action')"
            >
                {{ buttonText }}
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
