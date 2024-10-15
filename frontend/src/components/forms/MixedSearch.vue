<script setup lang="ts">
    import { mdiCreationOutline, mdiMagnify } from '@mdi/js'

    defineProps<{
        fastSearchPlaceholder?: string
        aiSearchPlaceholder?: string
    }>()
    const searchString = shallowRef('')
</script>
<template>
    <LayoutTabs :tabs="[]" default-tab="fast">
        <template #tabs="{ activeTab, setActiveTab }">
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
        <template #default="{ activeTab }">
            <div
                class="p-4 rounded-b-lg rounded-tr-lg transition-colors"
                :class="{
                    'pane-primary': activeTab === 'fast',
                    'pane-ai': activeTab === 'ai',
                }"
            >
                <div v-if="activeTab === 'fast'" class="flex">
                    <ControlsInput
                        v-model="searchString"
                        class="rounded-l grow"
                        :placeholder="
                            fastSearchPlaceholder ??
                            'Fast search, try typing a product name'
                        "
                    />
                    <ControlsCategorySelect />
                    <ButtonsBase class="rounded-r" :rounded="false">
                        Search
                    </ButtonsBase>
                </div>
                <div v-else-if="activeTab === 'ai'">
                    <ControlsInput
                        v-model="searchString"
                        variant="ai"
                        class="rounded"
                        :placeholder="aiSearchPlaceholder ?? 'AI search'"
                    />
                </div>
            </div>
        </template>
    </LayoutTabs>
</template>
