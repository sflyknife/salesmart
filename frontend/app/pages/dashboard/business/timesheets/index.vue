<script setup lang="ts">
    import { mdiClockOutline } from '@mdi/js'
    import dayjs from 'dayjs'
    import Grid from '~/components/layout/Grid.vue'
    import { useTimesheetsQuery } from '~~/graphql/queries/timesheets.hook'
    import { useTimesheetDeleteMutation } from '~~/graphql/mutations/timesheet-delete.hook'
    import { QueryTimesheetsOrderByColumn, SortOrder } from '~~/graphql/types'

    const page = useRoutePaginator()
    const {
        data,
        executeQuery: refetch,
        fetching,
    } = useTimesheetsQuery({
        variables: {
            page,
            orderBy: [
                {
                    column: QueryTimesheetsOrderByColumn.ServicedAt,
                    order: SortOrder.Desc,
                },
            ],
        },
        requestPolicy: 'cache-and-network',
    })
    const { executeMutation: deleteTimesheet } = useTimesheetDeleteMutation()

    useDashboardMeta({
        icon: String(mdiClockOutline),
    })
    const mappedData = computed(() => {
        return (
            data.value?.timesheets.data.map((ts) => {
                return {
                    id: ts.id,
                    client: ts.client.title,
                    service: ts.service.title,
                    servicedAt: dayjs(ts.servicedAt).format('ll'),
                    startedAt: dayjs(ts.startedAt).format('LT'),
                    finishedAt:
                        ts.finishedAt && dayjs(ts.finishedAt).format('LT'),
                    unbillableMinutes: ts.unbillableMinutes,
                    invoicedAt:
                        ts.invoicedAt && dayjs(ts.invoicedAt).format('ll'),
                    paidAt: ts.paidAt && dayjs(ts.paidAt).format('ll'),
                }
            }) ?? []
        )
    })
    const { promptDelete } = useGraphQLPrompt()
    const onDelete = (id: number) => {
        promptDelete('Timesheet', `this timesheet`, async () => {
            const resp = await deleteTimesheet({
                id,
            })
            await refetch()
            return resp
        })
    }
    const rowClass =
        'grid-cols-[2fr,2fr,2fr,1fr,1fr,1fr,1fr] items-center text-sm py-1'
</script>
<template>
    <div>
        <ui-delayed-teleport to="#dashboard-title-append">
            <ButtonsBase
                @click="$router.push('/dashboard/business/timesheets/new')"
                >New Timesheet</ButtonsBase
            >
        </ui-delayed-teleport>
        <Grid
            v-model:current-page="page"
            :items="mappedData"
            :row-class="rowClass"
            :fetching="fetching"
        >
            <template #header>
                <div>Date</div>
                <div>Client</div>
                <div>Service</div>
                <div>Start</div>
                <div>Finish</div>
                <div>Billing</div>
                <div>&nbsp;</div>
            </template>
            <template #default="{ item }">
                <div>{{ item.servicedAt }}</div>
                <div>{{ item.client }}</div>
                <div>{{ item.service }}</div>
                <div>{{ item.startedAt }}</div>
                <div>{{ item.finishedAt }}</div>
                <div>
                    {{ item.invoicedAt && `Invoiced: ${item.invoicedAt}` }}
                    {{ item.paidAt && item.invoicedAt && ' | ' }}
                    {{ item.paidAt && `Paid: ${item.paidAt}` }}
                    {{ !item.invoicedAt && !item.paidAt && 'Unbilled' }}
                </div>
                <div>
                    <ButtonsRowActions
                        rounded
                        size="sm"
                        @edit="
                            $router.push(
                                `/dashboard/business/timesheets/${item.id}`,
                            )
                        "
                        @delete="onDelete(item.id)"
                    />
                </div>
            </template>
        </Grid>
    </div>
</template>
