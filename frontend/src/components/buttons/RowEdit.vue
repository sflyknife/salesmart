<script setup lang="ts">
    import { mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    type ButtonType = 'Edit' | 'Delete'
    defineProps<{
        disabled?: ButtonType[]
        hidden?: ButtonType[]
    }>()

    defineEmits<{
        click: [ButtonType]
    }>()
</script>
<template>
    <div class="flex flex-nowrap">
        <ButtonsIcon
            v-if="!hidden?.includes('Edit')"
            size="sm"
            :icon="mdiPencil"
            :rounded="false"
            class="rounded-l mr-[1px]"
            :disabled="disabled?.includes('Edit')"
            @click="$emit('click', 'Edit')"
        />
        <ButtonsIcon
            v-if="!hidden?.includes('Delete')"
            size="sm"
            variant="error"
            :icon="mdiTrashCanOutline"
            :rounded="false"
            :disabled="disabled?.includes('Delete')"
            class="rounded-r"
            @click="$emit('click', 'Delete')"
        />
    </div>
</template>
