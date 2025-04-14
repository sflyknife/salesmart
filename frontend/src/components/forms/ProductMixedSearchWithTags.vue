<script setup lang="ts">
    import { mdiCreationOutline } from '@mdi/js'
    import type { AISearchTag } from '~/types/searchTag'
    import type { ProductSearchInput } from '~~/graphql/types'

    const props = defineProps<{
        initialSearchString?: string
        initialCategory?: string
        initialType?: 'fast' | 'ai'
        fetching?: boolean
    }>()
    const emit = defineEmits<{
        search: [search: null | ProductSearchInput]
    }>()
    const activeTab = shallowRef<'fast' | 'ai'>(props.initialType ?? 'fast')

    const {
        tags,
        doSearch,
        error,
        fetching: aiFetching,
        productSearchInput,
    } = useAIProductSearch()

    const onSubmit = ({
        searchString,
        category,
        type,
    }: {
        searchString: string
        category?: string
        type: 'fast' | 'ai'
    }) => {
        if (type === 'ai') {
            if (searchString?.trim()) {
                doSearch(searchString)
            } else {
                tags.value = []
            }
        } else {
            tags.value = []
            productSearchInput.value = {
                searchString,
                category,
                filters: null,
            }
        }
    }

    const onTagDeelte = (tag: AISearchTag) => {
        tags.value = tags.value.filter((t) => t.value !== tag.value)
    }

    watch(productSearchInput, () => {
        emit('search', productSearchInput.value)
    })

    const onPostHydration = () => {
        if (props.initialSearchString) {
            if (props.initialType === 'ai') {
                doSearch(props.initialSearchString)
            } else {
                productSearchInput.value = {
                    searchString: props.initialSearchString,
                    category: props.initialCategory,
                    filters: null,
                }
            }
        }
    }
</script>
<template>
    <div>
        <FormsProductMixedSearch
            :submitting="fetching || aiFetching"
            ai-search-placeholder="Try to describe what you need. Eg: a recipe of salad, fruits rich in Vitamin C..."
            :initial-category="initialCategory"
            :initial-search-string="initialSearchString"
            :initial-type="initialType"
            @search="onSubmit"
            @tab-change="activeTab = $event"
        >
            <template #after>
                <GraphQLError
                    v-if="error && activeTab === 'ai'"
                    :errors="error"
                    class="mt-4 text-center font-medium"
                >
                    <template #feature>
                        our
                        <SvgIcon
                            :icon="mdiCreationOutline"
                            class="inline-block"
                        />
                        AI smart search
                    </template>
                </GraphQLError>
            </template>
        </FormsProductMixedSearch>
        <TransitionsFadeInOut>
            <WidgetsAISearchTags
                v-if="activeTab === 'ai'"
                :tags="tags"
                size="sm"
                tag-class="mr-1 rounded"
                class="my-2"
                @delete:tag="onTagDeelte"
            />
        </TransitionsFadeInOut>
        <ClientOnly>
            <MountedTrigger @mounted="onPostHydration" />
        </ClientOnly>
    </div>
</template>
