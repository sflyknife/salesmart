<script setup lang="ts">
    import { mdiCreationOutline } from '@mdi/js'
    import dayjs from 'dayjs'
    import type { EChartsOption } from 'echarts'
    import { useAdminReportAiQuery } from '~~/graphql/queries/admin/report-ai.hook'

    const prompt = shallowRef('')

    const { data, fetching, error, executeQuery } = useAdminReportAiQuery({
        variables: {
            prompt: prompt,
        },
        requestPolicy: 'network-only',
        pause: true,
    })
    const chartError = shallowRef('')
    const themeStore = useThemeStore()
    const generateReport = () => {
        executeQuery()
    }

    const echartData = computed(() => {
        if (!data.value?.adminReportAI?.entries?.length) {
            return null
        }
        const color = themeStore.isDarkModeOn ? '#C7CBD2' : '#393C3F'

        const isCurrencyValue =
            data.value?.adminReportAI.reportType.includes('amount') ||
            data.value?.adminReportAI.reportType.includes('revenue')

        const option: EChartsOption = {
            xAxis: {
                type: 'category',
                data: data.value.adminReportAI.entries.map(
                    (entry) => entry.label,
                ),
                axisLabel: {
                    color,
                },
            },
            yAxis: {
                type: 'value',
                axisLabel: {
                    color,
                    formatter: (value: number) => {
                        if (isCurrencyValue) {
                            return formatCurrency(value)
                        }
                        return value.toString()
                    },
                },
            },
            series: [
                {
                    data: data.value.adminReportAI.entries.map(
                        (entry) => entry.value,
                    ),
                    type: data.value.adminReportAI.chartType as
                        | 'bar'
                        | 'line'
                        | 'pie',
                    itemStyle: {
                        color: themeStore.isDarkModeOn ? '#36A2EB' : '#FF6384',
                    },
                },
            ],
        }
        return option
    })
</script>
<template>
    <div>
        <div class="pane-ai w-full rounded-b-lg rounded-tr-lg p-4">
            <div class="flex w-full items-center">
                <ControlsInput
                    v-model="prompt"
                    variant="ai"
                    type="text"
                    class="grow rounded-l"
                    placeholder="Describe the report you want to generate, eg: Best sellers of this year"
                />
                <ButtonsBase
                    variant="ai"
                    :rounded="false"
                    class="rounded-r"
                    :loading="fetching"
                    @click="generateReport"
                >
                    <SvgIcon :icon="mdiCreationOutline" class="inline-block" />
                    Generate Report
                </ButtonsBase>
            </div>
        </div>
        <div>
            <h3
                v-if="data?.adminReportAI"
                class="label-ai my-4 text-center text-2xl"
            >
                {{ data.adminReportAI.title }}
                (
                {{
                    data.adminReportAI.startTimestamp
                        ? dayjs(data.adminReportAI.startTimestamp).format('ll')
                        : ''
                }}
                -
                {{
                    data.adminReportAI.endTimestamp
                        ? dayjs(data.adminReportAI.endTimestamp).format('ll')
                        : ''
                }}
                )
            </h3>
            <p v-if="error || chartError" class="my-4">
                {{ error?.message || chartError }}
            </p>
            <TransitionsFadeInOut>
                <div v-if="!prompt" class="pane-secondary my-4 rounded p-4">
                    <p class="mb-2 font-medium">
                        Try to describe the report you'd like to view. Here are
                        some examples to get you started:
                    </p>
                    <ul class="list-disc pl-8">
                        <li>Best sellers of this year</li>
                        <li>Top customers by order amount</li>
                        <li>Weekly revenue trent</li>
                        <li>
                            Most popular products by customers' reviews for the
                            last 3 months
                        </li>
                        <li>
                            Top products by sales amount for the last quarter in
                            a pie chart
                        </li>
                        <li>Top products by sales quantity</li>
                    </ul>
                </div>
            </TransitionsFadeInOut>
            <div v-if="data?.adminReportAI?.entries.length === 0">
                Oops, it looks like there are no data to display for this. Try
                to describe the report in a different way.
            </div>
            <UiChartsApacheEchart
                v-else-if="echartData"
                class="relative h-96 w-full"
                :option="echartData"
            />
        </div>
    </div>
</template>
