<script setup lang="ts">
    import dayjs from 'dayjs'
    import type { EChartsOption } from 'echarts'
    import { computed } from 'vue'
    import { useAdminReportCustomersQuery } from '~~/graphql/queries/admin/report-customers.hook'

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

    const { data, fetching } = useAdminReportCustomersQuery({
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
                data: data.value?.adminReportCustomers.map(
                    (item) => `${item.user.firstName} ${item.user.lastName}`,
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
                        return formatCurrency(value)
                    },
                },
            },
            series: [
                {
                    data: data.value?.adminReportCustomers.map(
                        (item) => item.value,
                    ),
                    type: 'bar',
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
        <h3 class="label-primary">Customers by amount of orders</h3>
        <UiChartsApacheEchart
            v-if="data?.adminReportCustomers?.length"
            class="relative h-96 w-full"
            :option="echartOption"
        />
        <div v-else-if="fetching">Loading ...</div>
        <div v-else>
            No data available between {{ dayjs(start).format('ll') }} and
            {{ dayjs(end).format('ll') }}
        </div>
    </div>
</template>
