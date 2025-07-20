<script setup lang="ts">
    import { mdiCreationOutline, mdiUndo } from '@mdi/js'
    defineProps<{
        generated: boolean
        aiDisabled: boolean
        aiLoading: boolean
        size?: 'sm' | 'md' | 'lg'
    }>()

    defineEmits<{
        aiClick: []
        aiRevert: []
    }>()
</script>
<template>
    <div class="text-right">
        <div>
            <ButtonsIcon
                v-if="generated"
                type="button"
                :icon="mdiUndo"
                variant="primary"
                class="mr-2"
                :size="size"
                @click="$emit('aiRevert')"
            />

            <ButtonsIcon
                type="button"
                :icon="mdiCreationOutline"
                variant="ai"
                :disabled="aiDisabled"
                :loading="aiLoading"
                :size="size"
                @click="$emit('aiClick')"
            />
        </div>
    </div>
</template>
