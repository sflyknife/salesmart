<script setup lang="ts">
    defineProps<{
        fastSearchPlaceholder?: string
        aiSearchPlaceholder?: string
    }>()
    const searchString = shallowRef('')
</script>
<template>
    <LayoutTabs :tabs="[]">
        <template #tabs="{ activeTab, setActiveTab }">
            <div
                class="px-2 py-1"
                :class="{
                    'border-t border-l border-r box-primary pane-primary rounded-tl rounded-tr':
                        activeTab === 'fast',
                    'label-primary': activeTab !== 'fast',
                }"
                @click="setActiveTab('fast')"
            >
                Fast Search
            </div>
            <div
                class="px-2 py-1"
                :class="{
                    'border-t border-l border-r box-ai pane-ai rounded-tl rounded-tr':
                        activeTab === 'ai',
                    'label-ai': activeTab !== 'ai',
                }"
                @click="setActiveTab('ai')"
            >
                AI Search
            </div>
        </template>
        <template #default="{ activeTab }">
            <div v-if="activeTab === 'fast'">
                <ControlsInput
                    v-model="searchString"
                    :placeholder="fastSearchPlaceholder ?? 'Fast search'"
                />
            </div>
            <div v-else-if="activeTab === 'ai'">
                <ControlsInput
                    v-model="searchString"
                    :placeholder="aiSearchPlaceholder ?? 'AI search'"
                />
            </div>
        </template>
    </LayoutTabs>
</template>
