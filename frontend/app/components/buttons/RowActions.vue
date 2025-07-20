<script setup lang="ts">
    import { mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    type ButtonType = 'Edit' | 'Delete'
    defineProps<{
        disabled?: ButtonType[]
        hidden?: ButtonType[]
        itemName?: string
        busy?: boolean
        rounded?: boolean
        size?: 'sm' | 'md' | 'lg'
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
            :size="size"
            :icon="mdiPencil"
            :rounded="false"
            :class="{ 'rounded-l': rounded }"
            :disabled="disabled?.includes('Edit')"
            @click="$emit('edit')"
        />
        <slot />
        <ButtonsIcon
            v-if="!hidden?.includes('Delete')"
            :size="size"
            variant="error"
            :icon="mdiTrashCanOutline"
            :rounded="false"
            :disabled="disabled?.includes('Delete')"
            :class="{ 'rounded-r': rounded }"
            @click="$emit('delete')"
        />
    </div>
</template>
