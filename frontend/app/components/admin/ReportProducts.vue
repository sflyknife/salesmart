<script setup lang="ts">
    import type { ChartConfiguration } from 'chart.js'
    import { Chart, registerables } from 'chart.js'
    import dayjs from 'dayjs'
    import { computed } from 'vue'
    import { useAdminReportProductsQuery } from '~~/graphql/queries/admin/report-products.hook'

    const props = defineProps<{
        start: number
        end: number
        flag: 'by-qty' | 'by-amount'
    }>()

    Chart.register(...registerables)
    const themeStore = useThemeStore()

    const inputRef = computed(() => ({
        start: props.start,
        end: props.end,
        flag: props.flag,
    }))
    const chartRef = ref<HTMLCanvasElement | null>(null)

    const { data, fetching } = useAdminReportProductsQuery({
        variables: {
            input: inputRef,
        },
        requestPolicy: 'cache-and-network',
    })

    watch(
        () => [data, chartRef.value, themeStore.isDarkModeOn],
        (_, __, cleanup) => {
            const chartData = data.value?.adminReportProducts
            if (!chartData || chartData.length === 0 || !chartRef.value) {
                return
            }
            const ctx = chartRef.value.getContext('2d')
            if (!ctx) {
                return
            }

            const labels = chartData.map((item) => item.product.title)
            const values = chartData.map((item) => item.value)
            const color = themeStore.isDarkModeOn ? '#C7CBD2' : '393C3F'
            const config: ChartConfiguration = {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label:
                                props.flag === 'by-amount'
                                    ? 'Amount of orders'
                                    : 'Number of orders',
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
                                    if (props.flag === 'by-amount') {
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
        <h3 class="label-primary">
            Products by {{ flag === 'by-qty' ? 'quantity' : 'amount' }}
        </h3>
        <canvas
            v-if="data?.adminReportProducts.length"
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
