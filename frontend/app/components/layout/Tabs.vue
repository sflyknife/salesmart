<script setup lang="ts" generic="T extends { title: string; value: string }">
    const props = defineProps<{
        tabs: T[]
        defaultTab?: string
        disabled?: boolean
        headerClass?: string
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
        <div class="flex" :class="headerClass">
            <slot
                :active-tab="activeTab"
                name="tabs"
                :set-active-tab="setActiveTab"
            >
                <template v-for="tab in tabs" :key="tab.value">
                    <slot
                        name="tab"
                        :tab="tab"
                        :active-tab="activeTab"
                        @change="setActiveTab(tab.value)"
                    >
                        <div @click="activeTab = tab.value">
                            {{ tab.title }}
                        </div>
                    </slot>
                </template>
            </slot>
        </div>
        <slot :active-tab="activeTab" />
    </div>
</template>
