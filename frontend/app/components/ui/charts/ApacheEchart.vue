<script setup lang="ts">
    import type { ECharts, EChartsOption } from 'echarts'
    import { init as initEchart } from 'echarts'
    const { ssrContext } = useNuxtApp()

    const props = defineProps<{
        option: EChartsOption
    }>()
    const chartDivRef = ref<HTMLElement | null>(null)
    const chartRef = ref<ECharts | null>(null)

    const updateChart = useDebounceFn(() => {
        if (chartRef.value && !ssrContext) {
            chartRef.value.resize()
            chartRef.value.setOption(props.option)
        }
    }, 200)

    watch(
        () => props.option,
        () => {
            updateChart()
        },
    )

    onMounted(() => {
        if (chartDivRef.value && !ssrContext) {
            // Initialize ECharts instance
            const chart = (chartRef.value = initEchart(chartDivRef.value))

            // Set initial option
            chart.setOption(props.option)

            // Resize chart on window resize
            window.addEventListener('resize', updateChart)
        }
    })
</script>
<template>
    <div ref="chartDivRef"></div>
</template>
