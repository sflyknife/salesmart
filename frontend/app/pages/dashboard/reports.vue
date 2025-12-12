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
                    class="mr-1 px-3 py-1.5"
                    :class="{
                        'pane-primary rounded-tl rounded-tr':
                            activeTab === 'common',
                        'label-primary cursor-pointer rounded-t transition-colors hover:bg-primary-50 dark:hover:bg-primary-800':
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
                    class="mr-1 px-3 py-1.5"
                    :class="{
                        'pane-ai rounded-tl rounded-tr': activeTab === 'ai',
                        'label-ai cursor-pointer rounded-t transition-colors hover:bg-ai-50 dark:hover:bg-ai-800':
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
