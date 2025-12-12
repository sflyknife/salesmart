<script setup lang="ts">
    import dayjs from 'dayjs'
    import type { EChartsOption } from 'echarts'
    import { computed } from 'vue'
    import { useAdminReportProductsQuery } from '~~/graphql/queries/admin/report-products.hook'

    const props = defineProps<{
        start: number
        end: number
        flag: 'by-qty' | 'by-amount'
    }>()

    const themeStore = useThemeStore()

    const inputRef = computed(() => ({
        start: props.start,
        end: props.end,
        flag: props.flag,
    }))

    const { data, fetching } = useAdminReportProductsQuery({
        variables: {
            input: inputRef,
        },
        requestPolicy: 'cache-and-network',
    })

    const echartOption = computed(() => {
        // replace chartjs with echarts
        const color = themeStore.isDarkModeOn ? '#C7CBD2' : '393C3F'
        const option: EChartsOption = {
            xAxis: {
                type: 'category',
                data: data.value?.adminReportProducts.map(
                    (item) => item.product.title,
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
                        if (props.flag === 'by-amount') {
                            return formatCurrency(value)
                        }
                        return value.toString()
                    },
                },
            },
            series: [
                {
                    data: data.value?.adminReportProducts.map(
                        (item) => item.value,
                    ),
                    type: 'bar',
                    itemStyle: {
                        color: themeStore.isDarkModeOn
                            ? 'rgba(54, 162, 235, 0.2)'
                            : 'rgba(255, 99, 132, 0.2)',
                        borderColor: themeStore.isDarkModeOn
                            ? 'rgba(54, 162, 235, 1)'
                            : 'rgba(255, 99, 132, 1)',
                        borderWidth: 1,
                    },
                },
            ],
        }
        return option
    })
</script>
<template>
    <div>
        <h3 class="label-primary">
            Products by {{ flag === 'by-qty' ? 'quantity' : 'amount' }}
        </h3>
        <UiChartsApacheEchart
            v-if="data?.adminReportProducts.length"
            :option="echartOption"
            class="relative h-96 w-full"
        />
        <div v-else-if="fetching">Loading ...</div>
        <div v-else>
            No data available between {{ dayjs(start).format('ll') }} and
            {{ dayjs(end).format('ll') }}
        </div>
    </div>
</template>
