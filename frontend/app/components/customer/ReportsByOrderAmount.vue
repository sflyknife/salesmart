<script setup lang="ts">
    import type { ChartConfiguration } from 'chart.js'
    import { Chart, registerables } from 'chart.js'
    import dayjs from 'dayjs'
    import { computed } from 'vue'
    import { useAdminReportCustomersQuery } from '~~/graphql/queries/admin/report-customers.hook'

    Chart.register(...registerables)
    const themeStore = useThemeStore()
    const props = defineProps<{
        start: number
        end: number
    }>()

    const inputRef = computed(() => ({
        start: props.start,
        end: props.end,
        flag: 'by-amount',
    }))
    const chartRef = ref<HTMLCanvasElement | null>(null)

    const { data, fetching } = useAdminReportCustomersQuery({
        variables: {
            input: inputRef,
        },
        requestPolicy: 'cache-and-network',
    })

    watch(
        () => [data.value, chartRef.value, themeStore.isDarkModeOn],
        (_, __, cleanup) => {
            const chartData = data.value?.adminReportCustomers
            if (!chartData || chartData.length === 0 || !chartRef.value) {
                return
            }
            const ctx = chartRef.value.getContext('2d')
            if (!ctx) {
                return
            }

            const labels = chartData.map(
                (item) => `${item.user.firstName} ${item.user.lastName}`,
            )
            const values = chartData.map((item) => item.value)
            const color = themeStore.isDarkModeOn ? '#C7CBD2' : '393C3F'
            const config: ChartConfiguration = {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Amount of orders',
                            data: values,
                            backgroundColor: themeStore.isDarkModeOn
                                ? 'rgba(54, 162, 235, 0.2)'
                                : 'rgba(255, 99, 132, 0.2)',
                            borderColor: themeStore.isDarkModeOn
                                ? 'rgba(54, 162, 235, 1)'
                                : 'rgba(255, 99, 132, 1)',
                            borderWidth: 1,
                        },
                    ],
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color,
                                callback: (value) => {
                                    return formatCurrency(value as number)
                                },
                            },
                        },
                        x: {
                            ticks: {
                                color,
                            },
                        },
                    },
                    color,
                },
            }

            const chart = new Chart(ctx, config)
            cleanup(() => {
                chart.destroy()
            })
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <div>
        <h3 class="label-primary">Customers by amount of orders</h3>
        <canvas
            v-if="data?.adminReportCustomers?.length"
            ref="chartRef"
            class="w-full h-96"
        />
        <div v-else-if="fetching">Loading ...</div>
        <div v-else>
            No data available between {{ dayjs(start).format('ll') }} and
            {{ dayjs(end).format('ll') }}
        </div>
    </div>
</template>
