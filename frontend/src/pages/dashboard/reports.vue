<script setup lang="ts">
    import { mdiCalendarClockOutline, mdiCreation } from '@mdi/js'
    const route = useRoute()
    const tabs = [
        { title: 'Common Reports', value: 'common' },
        { title: 'AI Reports', value: 'ai' },
    ]

    const activeTab = ref<'common' | 'ai'>(
        route.name?.toString().includes('ai') ? 'ai' : 'common',
    )

    watch(activeTab, (tab) => {
        navigateTo(
            tab === 'ai' ? '/dashboard/reports/ai' : '/dashboard/reports',
        )
    })
</script>
<template>
    <div>
        <AdminDashboardTitle> Reports </AdminDashboardTitle>
        <LayoutTabs v-model:active-tab="activeTab" :tabs="tabs">
            <template #tabs>
                <div
                    class="px-3 py-1.5 mr-1"
                    :class="{
                        'pane-primary rounded-tl rounded-tr':
                            activeTab === 'common',
                        'label-primary hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors cursor-pointer rounded-t':
                            activeTab !== 'common',
                    }"
                    @click="activeTab = 'common'"
                >
                    <SvgIcon
                        :icon="mdiCalendarClockOutline"
                        class="inline-block"
                    />
                    Common Reports
                </div>
                <div
                    class="px-3 py-1.5 mr-1"
                    :class="{
                        'pane-ai rounded-tl rounded-tr': activeTab === 'ai',
                        'label-ai hover:bg-ai-50 dark:hover:bg-ai-800 transition-colors cursor-pointer rounded-t':
                            activeTab !== 'ai',
                    }"
                    @click="activeTab = 'ai'"
                >
                    <SvgIcon :icon="mdiCreation" class="inline-block" />
                    AI Reports
                </div>
            </template>
        </LayoutTabs>
        <RouterView />
    </div>
</template>
