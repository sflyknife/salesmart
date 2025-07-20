<script setup lang="ts">
    import { mdiCreationOutline, mdiMagnify } from '@mdi/js'
    import SvgIcon from '../SvgIcon.vue'

    const props = defineProps<{
        initialSearchString?: string
        initialCategory?: string
        initialType?: 'fast' | 'ai'
        fetching?: boolean
        fastSearchPlaceholder?: string
        aiSearchPlaceholder?: string
        submitting?: boolean
        error?: string | null
    }>()

    const emit = defineEmits<{
        search: [
            data: {
                searchString: string
                category?: string
                type: 'fast' | 'ai'
            },
        ]
        tabChange: ['fast' | 'ai']
    }>()

    const activeTab = shallowRef<'fast' | 'ai'>(props.initialType ?? 'fast')

    const params = shallowReactive({
        searchString: props.initialSearchString ?? '',
        category: props.initialCategory ?? '',
    })

    const messageStore = useMessageStore()

    const onSubmit = () => {
        if (!params.searchString) {
            emit('search', {
                searchString: '',
                type: activeTab.value,
            })
            return
        }

        if (activeTab.value === 'ai') {
            if (params.searchString.length <= 12) {
                messageStore.fireToastMessage({
                    message: 'Please describe your search in more detail',
                    type: 'error',
                })
                return
            }
            emit('search', {
                searchString: params.searchString,
                type: activeTab.value,
            })
        } else {
            emit('search', {
                searchString: params.searchString,
                category: '',
                type: activeTab.value,
            })
        }
    }

    const onClear = () => {
        params.searchString = ''
        emit('search', {
            searchString: '',
            type: activeTab.value,
        })
    }
    watch(activeTab, () => {
        emit('tabChange', activeTab.value)
    })
</script>
<template>
    <LayoutTabs
        v-model:active-tab="activeTab"
        :tabs="[]"
        :disabled="submitting"
    >
        <template #tabs="{ setActiveTab }">
            <div
                class="px-3 py-1.5 mr-1"
                :class="{
                    'pane-primary rounded-tl rounded-tr': activeTab === 'fast',
                    'label-primary hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors cursor-pointer rounded-t':
                        activeTab !== 'fast',
                }"
                @click="setActiveTab('fast')"
            >
                <SvgIcon :icon="mdiMagnify" class="inline-block" />
                Fast Search
            </div>
            <div
                class="px-3 py-1.5"
                :class="{
                    'pane-ai rounded-tl rounded-tr': activeTab === 'ai',
                    'label-ai hover:bg-ai-50 dark:hover:bg-ai-800 transition-colors cursor-pointer rounded-t':
                        activeTab !== 'ai',
                }"
                @click="setActiveTab('ai')"
            >
                <SvgIcon :icon="mdiCreationOutline" class="inline-block" />
                AI Search
            </div>
        </template>
        <template #default>
            <form
                class="p-4 rounded-b-lg rounded-tr-lg transition-colors"
                :class="{
                    'pane-primary': activeTab === 'fast',
                    'pane-ai': activeTab === 'ai',
                }"
                name="product-search-form"
                @submit.prevent="onSubmit"
            >
                <div v-if="activeTab === 'fast'" class="flex">
                    <div class="grow relative">
                        <ControlsInput
                            v-model="params.searchString"
                            name="search-string"
                            class="rounded-l w-full"
                            :placeholder="
                                fastSearchPlaceholder ??
                                'Fast search, try typing a product name'
                            "
                        />
                        <ButtonsInputClear
                            v-if="params.searchString"
                            class="absolute top-1/2 -translate-y-1/2 right-1"
                            @click="onClear"
                        />
                    </div>
                    <ClientOnly>
                        <ControlsCategorySelect
                            v-model="params.category"
                            show-empty
                        />
                    </ClientOnly>
                    <ButtonsBase
                        class="rounded-r"
                        :rounded="false"
                        type="submit"
                        :loading="submitting"
                    >
                        Search
                    </ButtonsBase>
                </div>
                <div v-else-if="activeTab === 'ai'" class="flex">
                    <div class="grow relative">
                        <ControlsInput
                            v-model="params.searchString"
                            variant="ai"
                            name="search-string"
                            class="rounded-l w-full"
                            :placeholder="aiSearchPlaceholder ?? 'AI search'"
                        />
                        <ButtonsInputClear
                            v-if="params.searchString"
                            class="absolute top-1/2 -translate-y-1/2 right-1"
                            @click="onClear"
                        />
                    </div>
                    <ButtonsBase
                        class="rounded-r leading-tight"
                        :rounded="false"
                        variant="ai"
                        type="submit"
                        :loading="submitting"
                    >
                        <SvgIcon
                            :icon="mdiCreationOutline"
                            class="inline-block"
                        />
                        Search
                    </ButtonsBase>
                </div>
                <slot name="after" />
            </form>
        </template>
    </LayoutTabs>
</template>
