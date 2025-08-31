<script setup lang="ts" generic="T extends { title: string; value: string }">
    const props = defineProps<{
        tabs: T[]
        defaultTab?: string
        disabled?: boolean
    }>()
    const activeTab = defineModel<string | null>('activeTab', { default: null })

    if ((props.defaultTab || props.tabs.length) && activeTab.value === null) {
        activeTab.value = props.defaultTab ?? props.tabs[0]?.value ?? null
    }

    const setActiveTab = (tab: string) => {
        if (props.disabled) {
            return
        }
        activeTab.value = tab
    }
</script>
<template>
    <div>
        <div class="flex">
            <slot
                :active-tab="activeTab"
                name="tabs"
                :set-active-tab="setActiveTab"
            >
                <div
                    v-for="tab in tabs"
                    :key="tab.value"
                    @click="activeTab = tab.value"
                >
                    {{ tab.title }}
                </div>
            </slot>
        </div>
        <slot :active-tab="activeTab" />
    </div>
</template>
