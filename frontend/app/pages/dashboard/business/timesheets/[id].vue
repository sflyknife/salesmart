<script setup lang="ts">
    import type { TimesheetCreateInput } from '~~/graphql/types'

    const formData = ref<TimesheetCreateInput>()
</script>

<template>
    <div>
        <FormsBusinessTimesheet
            id="timesheet-form"
            @submit="formData = $event"
        />
        <div>
            <ButtonsBase type="submit" form="timesheet-form">Save</ButtonsBase>
        </div>
        <pre>
            {{ JSON.stringify(formData, null, 2) }}
        </pre>
    </div>
</template>
