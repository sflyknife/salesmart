<script setup lang="ts">
    import type { AISearchTag } from '~/types/searchTag'
    defineProps<{
        tags: AISearchTag[]
        tagClass?: string | { [key: string]: boolean } | string[]
        size?: 'sm' | 'md' | 'lg'
    }>()
    defineEmits<{
        'delete:tag': [tag: AISearchTag]
    }>()
</script>
<template>
    <div class="flex">
        <TransitionsFadeInOutGroup>
            <WidgetsTag
                v-for="tag in tags"
                :key="tag.value"
                :label="tag.label"
                :value="tag"
                deletable
                variant="ai"
                :size="size"
                :class="tagClass"
                @delete="() => $emit('delete:tag', tag)"
            />
        </TransitionsFadeInOutGroup>
    </div>
</template>
