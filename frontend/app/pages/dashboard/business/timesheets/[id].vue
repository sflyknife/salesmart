<script setup lang="ts">
    import { mdiClockOutline } from '@mdi/js'
    import { computed } from 'vue'
    import { useRoute, useRouter } from 'vue-router'
    import type { TimesheetInput } from '~~/graphql/types'
    import { useTimesheetQuery } from '~~/graphql/queries/timesheet.hook'
    import { useTimesheetCreateMutation } from '~~/graphql/mutations/timesheet-create.hook'
    import { useTimesheetUpdateMutation } from '~~/graphql/mutations/timesheet-update.hook'
    import dayjs from 'dayjs'

    const route = useRoute()
    const router = useRouter()
    const timesheetId = computed(() =>
        route.params.id === 'new' ? 0 : Number(route.params.id as string),
    )
    const messageStore = useMessageStore()

    const { data } = useTimesheetQuery({
        variables: {
            id: timesheetId,
        },
        pause: computed(() => !timesheetId.value),
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: createTimesheet, fetching: creating } =
        useTimesheetCreateMutation()
    const { executeMutation: updateTimesheet, fetching: updating } =
        useTimesheetUpdateMutation()

    const onSubmit = (data: TimesheetInput) => {
        const inputData = { ...data } as TimesheetInput & { id?: number }
        delete inputData['id']

        if (timesheetId.value) {
            updateTimesheet({
                id: timesheetId.value,
                input: {
                    ...inputData,
                },
            }).then((resp) => {
                if (resp.data?.timesheetUpdate) {
                    messageStore.fireToastMessage({
                        message: 'Timesheet updated',
                        type: 'success',
                    })
                } else {
                    const error = getErrorMessage(resp)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to update timesheet',
                        type: 'error',
                    })
                }
            })
        } else {
            createTimesheet({
                input: inputData,
            }).then((resp) => {
                if (resp.data?.timesheetCreate) {
                    messageStore.fireToastMessage({
                        message: 'Timesheet created',
                        type: 'success',
                    })
                    router.push(
                        `/dashboard/business/timesheets/${resp.data.timesheetCreate.id}`,
                    )
                } else {
                    const error = getErrorMessage(resp)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to create timesheet',
                        type: 'error',
                    })
                }
            })
        }
    }

    useDashboardMeta({
        icon: mdiClockOutline,
        title: computed(() =>
            timesheetId.value
                ? data.value?.timesheet
                    ? dayjs(data.value.timesheet.servicedAt).format('LLL')
                    : ''
                : 'New Timesheet',
        ),
    })
</script>

<template>
    <div>
        <FormsBusinessTimesheet
            id="timesheet-form"
            :timesheet="data?.timesheet ?? null"
            @submit="onSubmit"
        />
        <ButtonsBase
            :loading="creating || updating"
            type="submit"
            form="timesheet-form"
        >
            Save
        </ButtonsBase>
    </div>
</template>
