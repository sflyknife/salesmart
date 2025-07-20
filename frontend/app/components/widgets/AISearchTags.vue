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
    <div class="flex flex-wrap gap-2">
        <TransitionsFadeInOutGroup>
            <WidgetsTag
                v-for="tag in tags"
                :key="tag.value"
                :label="tag.label"
                :value="tag"
                deletable
                variant="ai"
                :size="size"
                :class="[tagClass, 'flex-nowrap']"
                @delete="() => $emit('delete:tag', tag)"
            />
        </TransitionsFadeInOutGroup>
    </div>
</template>
