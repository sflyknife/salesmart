<script setup lang="ts">
    const { tags, doSearch, fetching } = useAIProductSearch()

    const onSubmit = ({
        searchString,
        type,
    }: {
        searchString: string
        category?: string
        type: 'fast' | 'ai'
    }) => {
        if (type === 'ai') {
            doSearch(searchString)
        }
    }
</script>
<template>
    <div>
        <FormsMixedSearch
            :submitting="fetching"
            ai-search-placeholder="Try to describe what you need. Eg: a healthy meal, a tasty salad, a Japanese cheese cake..."
            @search="onSubmit"
        />
        <WidgetsAISearchTags
            :tags="tags"
            size="sm"
            tag-class="mr-1 rounded"
            class="my-2"
        />
    </div>
</template>
