<script setup lang="ts">
    import { mdiBriefcaseVariantOutline } from '@mdi/js'

    useDashboardMeta(
        { icon: String(mdiBriefcaseVariantOutline) },
        true,
        '/dashboard/business',
    )
</script>
<template>
    <div>
        <NuxtPage />
    </div>
</template>
