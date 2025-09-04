<script setup lang="ts">
    import { mdiClockOutline } from '@mdi/js'

    useDashboardMeta({
        icon: String(mdiClockOutline),
    })
</script>
<template>
    <div>
        <ui-delayed-teleport to="#dashboard-title-append">
            <ButtonsBase
                @click="$router.push('/dashboard/business/timesheets/new')"
                >New Timesheet</ButtonsBase
            >
        </ui-delayed-teleport>
    </div>
</template>
