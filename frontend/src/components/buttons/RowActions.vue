<script setup lang="ts">
    import { mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    type ButtonType = 'Edit' | 'Delete'
    defineProps<{
        disabled?: ButtonType[]
        hidden?: ButtonType[]
        itemName?: string
        busy?: boolean
    }>()

    defineEmits<{
        edit: []
        delete: []
    }>()
</script>
<template>
    <div class="inline-grid grid-flow-col gap-x-[1px]">
        <ButtonsIcon
            v-if="!hidden?.includes('Edit')"
            size="sm"
            :icon="mdiPencil"
            :rounded="false"
            class="rounded-l"
            :disabled="disabled?.includes('Edit')"
            @click="$emit('edit')"
        />
        <slot />
        <ButtonsIcon
            v-if="!hidden?.includes('Delete')"
            size="sm"
            variant="error"
            :icon="mdiTrashCanOutline"
            :rounded="false"
            :disabled="disabled?.includes('Delete')"
            class="rounded-r"
            @click="$emit('delete')"
        />
    </div>
</template>
