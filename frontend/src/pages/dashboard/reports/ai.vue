<script setup lang="ts">
    import { mdiCreationOutline } from '@mdi/js'
    import { Chart, registerables, type ChartConfiguration } from 'chart.js'
    import dayjs from 'dayjs'
    import { useAdminReportAiQuery } from '~~/graphql/queries/admin/report-ai.hook'

    const prompt = shallowRef('')
    const chartRef = ref<HTMLCanvasElement | null>(null)
    Chart.register(...registerables)

    const { data, fetching, error, executeQuery } = useAdminReportAiQuery({
        variables: {
            prompt: prompt,
        },
        requestPolicy: 'network-only',
        pause: true,
    })
    const chartError = shallowRef('')
    const themeStore = useThemeStore()

    const chartData = computed(() => {
        if (!data.value?.adminReportAI?.entries?.length) {
            return null
        }
        const color = themeStore.isDarkModeOn ? '#C7CBD2' : '#393C3F'
        const backgroundColor = themeStore.isDarkModeOn
            ? 'rgba(54, 162, 235, 0.2)'
            : 'rgba(255, 99, 132, 0.2)'
        const borderColor = themeStore.isDarkModeOn
            ? 'rgba(54, 162, 235, 1)'
            : 'rgba(255, 99, 132, 1)'

        const seriesName = data.value?.adminReportAI.seriesName || 'Value'

        const isCurrencyValue =
            data.value?.adminReportAI.reportType.includes('amount') ||
            data.value?.adminReportAI.reportType.includes('revenue')

        const plugins = isCurrencyValue
            ? {
                  tooltip: {
                      callbacks: {
                          label: (context: {
                              dataset: { label: string }
                              parsed: number | { y: number }
                          }) => {
                              const label = context.dataset.label || ''
                              if (label) {
                                  const value =
                                      typeof context.parsed === 'number'
                                          ? context.parsed
                                          : context.parsed.y
                                  return `${label}: ${formatCurrency(value)}`
                              }
                              return ''
                          },
                      },
                  },
              }
            : undefined

        const options = {
            color,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color,
                        callback: (value: number) => {
                            if (isCurrencyValue) {
                                return formatCurrency(value as number)
                            }
                            return value
                        },
                    },
                },
                x: {
                    ticks: {
                        color,
                    },
                },
            },
            plugins,
        }
        switch (data.value.adminReportAI.chartType) {
            case 'line':
                return {
                    type: 'line',
                    data: {
                        labels: data.value.adminReportAI.entries.map(
                            (entry) => entry.label,
                        ),
                        datasets: [
                            {
                                label: seriesName,
                                data: data.value.adminReportAI.entries.map(
                                    (entry) => entry.value,
                                ),
                                fill: false,
                                backgroundColor,
                                borderColor,
                                tension: 0.1,
                            },
                        ],
                    },
                    options,
                }
            case 'bar':
                return {
                    type: 'bar',
                    data: {
                        labels: data.value.adminReportAI.entries.map(
                            (entry) => entry.label,
                        ),
                        datasets: [
                            {
                                label: seriesName,
                                data: data.value.adminReportAI.entries.map(
                                    (entry) => entry.value,
                                ),
                                backgroundColor,
                                borderColor,
                                borderWidth: 1,
                            },
                        ],
                    },
                    options,
                }
            case 'pie':
                return {
                    type: 'pie',
                    data: {
                        labels: data.value.adminReportAI.entries.map(
                            (entry) => entry.label,
                        ),
                        datasets: [
                            {
                                label: seriesName,
                                data: data.value.adminReportAI.entries.map(
                                    (entry) => entry.value,
                                ),
                                borderWidth: 1,
                            },
                        ],
                    },
                    options: {
                        color,
                        plugins,
                    },
                }
            default:
                return null
        }
    })

    const generateReport = () => {
        executeQuery()
    }

    watch(
        () => [chartData.value, chartRef.value],
        ([chartData], __, cleanup) => {
            chartError.value = ''
            if (!chartData || !chartRef.value) {
                return
            }
            const ctx = chartRef.value.getContext('2d')
            if (!ctx) {
                return
            }
            try {
                const chart = new Chart(ctx, chartData as ChartConfiguration)
                cleanup(() => {
                    chart.destroy()
                })
            } catch (e) {
                if (!error.value) {
                    chartError.value =
                        'There was an error generating the report'
                }
            }
        },
    )
</script>
<template>
    <div>
        <div class="p-4 w-full pane-ai rounded-b-lg rounded-tr-lg">
            <div class="flex items-center w-full">
                <ControlsInput
                    v-model="prompt"
                    variant="ai"
                    type="text"
                    class="rounded-l grow"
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
                class="label-ai my-4 text-2xl text-center"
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
                <div v-if="!prompt" class="pane-secondary p-4 rounded my-4">
                    <p class="font-medium mb-2">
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
            <canvas
                v-if="chartData"
                ref="chartRef"
                class="w-full h-96 max-h-[50dvh]"
            />
        </div>
    </div>
</template>
