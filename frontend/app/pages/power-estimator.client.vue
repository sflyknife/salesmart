<script setup lang="ts">
    import { mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    import { Chart, registerables } from 'chart.js'
    import type { EChartsOption } from 'echarts'
    import type { DailyUsage, DayName, Plan } from '~/types/powerEstimator'

    const plans = useLocalStorage<Plan[]>('power-estimator-plans', [
        {
            name: 'Meridian Energy',
            dailyCharge: 1.725,
            peakRate: 0.2953,
            offPeakRate: 0.262,
            weekendPeakRate: 0.2953,
            weekendOffPeakRate: 0.262,
            offPeakHours: [0, 1, 2, 3, 4, 5, 6, 7, 23],
            visible: true,
        },
        {
            name: 'Contact Good Charge',
            dailyCharge: 3.279,
            peakRate: 0.307,
            offPeakRate: 0.1518,
            weekendPeakRate: 0.307,
            weekendOffPeakRate: 0.1518,
            offPeakHours: [0, 1, 2, 3, 4, 5, 21, 22, 23],
            visible: true,
        },
        {
            name: 'Contact Good Night',
            dailyCharge: 3.279,
            peakRate: 0.40135,
            offPeakRate: 0,
            weekendPeakRate: 0.40135,
            weekendOffPeakRate: 0.40135,
            offPeakHours: [21, 22, 23],
            visible: true,
        },
    ])
    const usageModalOpen = ref(false)
    const planModelOpen = ref(false)
    const editingPlan = ref<Plan | null>(null)

    useHead({
        title: 'Power Estimator',
    })

    const dailyUsages = useLocalStorage<DailyUsage[]>(
        'power-estimator-daily-usages',
        Array.from({ length: 7 }, (_, i) => {
            const day = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'][
                i
            ] as DayName
            const hourlyUsage: Record<string, number> = {}
            for (let hour = 0; hour < 24; hour++) {
                // Weekdays, high usage hours 21:00 - 23:00
                // Weekends, high usage hours 11, 12, 13, 21, 22, 23
                // Set high usage to 2.5 kWh, 0.5 kWh otherwise

                const isWeekend = i >= 5
                const isHighUsageHour = isWeekend
                    ? [11, 12, 13, 21, 22, 23].includes(hour)
                    : [21, 22, 23].includes(hour)
                const usageValue = isHighUsageHour ? 2.5 : 0.5
                hourlyUsage[hour.toString()] = usageValue
            }
            return {
                day,
                hourlyUsage,
            }
        }),
    )

    const costMatrix = computed(() => {
        const matrix: {
            plan: Plan
            totalUsage: number
            totalCost: number
            peakCost: number
            peakUsage: number
            fixedCost: number
            offPeakCost: number
        }[] = []
        plans.value
            .filter((p) => p.visible)
            .map((plan) => {
                /// estimate 4 weeks of usage
                let totalCost = 0
                let totalUsage = 0
                let peakUsage = 0
                let peakCost = 0
                let offPeakCost = 0
                let fixedCost = 0
                for (let week = 0; week < 4; week++) {
                    dailyUsages.value.forEach((dailyUsage) => {
                        totalCost += plan.dailyCharge
                        fixedCost += plan.dailyCharge
                        for (let hour = 0; hour < 24; hour++) {
                            const usage =
                                dailyUsage.hourlyUsage[hour.toString()]!
                            totalUsage += usage
                            const isWeekend =
                                dailyUsage.day === 'Sat' ||
                                dailyUsage.day === 'Sun'
                            if (plan.offPeakHours.includes(hour)) {
                                const cost =
                                    usage *
                                    (isWeekend
                                        ? plan.weekendOffPeakRate
                                        : plan.offPeakRate)
                                totalCost += cost
                                offPeakCost += cost
                            } else {
                                const cost =
                                    usage *
                                    (isWeekend
                                        ? plan.weekendPeakRate
                                        : plan.peakRate)
                                totalCost += cost
                                peakCost += cost
                                peakUsage += usage
                            }
                        }
                    })
                }
                matrix.push({
                    plan,
                    totalUsage,
                    totalCost,
                    peakUsage,
                    peakCost,
                    fixedCost,
                    offPeakCost,
                })
            })

        return matrix
    })

    const addPlan = () => {
        planModelOpen.value = true
        editingPlan.value = null
    }

    const removePlan = (planToRemove: Plan) => {
        plans.value = plans.value.filter((plan) => plan !== planToRemove)
        redraw()
    }

    Chart.register(...registerables)
    const usageChartOption = computed(() => {
        const labels = costMatrix.value.map((entry) => entry.plan.name)
        const options: EChartsOption = {
            tooltip: {
                trigger: 'axis',
                axisPointer: {
                    type: 'shadow',
                },
            },
            legend: {
                top: 0,
            },
            grid: {
                left: 8,
                right: 8,
                top: 32,
                bottom: 8,
                containLabel: true,
            },
            // Horizontal bars: value axis on x, categories on y (like indexAxis: 'y')
            xAxis: [
                {
                    type: 'value',
                    name: 'Cost ($)',
                    nameLocation: 'end',
                    axisLabel: {
                        formatter: (value: number) =>
                            new Intl.NumberFormat('en-NZ', {
                                style: 'currency',
                                currency: 'NZD',
                            }).format(value),
                    },
                },
                {
                    type: 'value',
                    name: 'Usage (kWh)',
                    nameLocation: 'end',
                    position: 'top', // roughly analogous to a second axis on the opposite side
                    axisLabel: {
                        formatter: (value: number) => `${value} kWh`,
                    },
                    // don't draw grid lines from this axis, similar to drawOnChartArea: false
                    splitLine: { show: false },
                },
            ],
            yAxis: {
                type: 'category',
                data: labels,
            },
            series: [
                // Cost: cost series (on xAxis 0)
                {
                    name: 'Fixed Charge ($)',
                    type: 'bar',
                    stack: 'Cost',
                    xAxisIndex: 0,
                    data: costMatrix.value.map((entry) =>
                        Number(entry.fixedCost.toFixed(2)),
                    ),
                    // Rough analogue to barPercentage/categoryPercentage:
                    // (shared across series in ECharts)
                },
                {
                    name: 'Peak Cost ($)',
                    type: 'bar',
                    stack: 'Cost',
                    xAxisIndex: 0,
                    data: costMatrix.value.map((entry) =>
                        Number(entry.peakCost.toFixed(2)),
                    ),
                },
                {
                    name: 'Off-Peak Cost ($)',
                    type: 'bar',
                    stack: 'Cost',
                    xAxisIndex: 0,
                    data: costMatrix.value.map((entry) =>
                        Number(entry.offPeakCost.toFixed(2)),
                    ),
                },

                // Usage kw.h: usage series (on xAxis 1)
                {
                    name: 'Peak Usage (kWh)',
                    type: 'bar',
                    stack: 'Usage kw.h',
                    xAxisIndex: 1, // equivalent to yAxisID: 'y1' using second value axis
                    data: costMatrix.value.map((entry) =>
                        Number(entry.peakUsage.toFixed(2)),
                    ),
                },
                {
                    name: 'Off-Peak Usage (kWh)',
                    type: 'bar',
                    stack: 'Usage kw.h',
                    xAxisIndex: 1,
                    data: costMatrix.value.map((entry) =>
                        Number((entry.totalUsage - entry.peakUsage).toFixed(2)),
                    ),
                },
            ],
        }
        return options
    })
    const consumptionChartOption = computed(() => {
        const labels = Array.from({ length: 24 }, (_, i) => `${i}:00`)
        const datasets = dailyUsages.value.map((d) => ({
            label: d.day,
            data: Object.values(d.hourlyUsage),
            fill: false,
            tension: 0.4,
        }))
        const option: EChartsOption = {
            // ECharts is responsive by default; sizing is controlled by the container
            grid: {
                containLabel: true,
            },

            xAxis: {
                type: 'category',
                data: labels,
            },

            yAxis: {
                type: 'value',
                min: 0,
                // similar to your Chart.js max = globalMax * 1.25
                max: function (value) {
                    return value.max * 1.25
                },
                axisLabel: {
                    show: false, // ticks.display = false
                },
            },

            tooltip: {
                trigger: 'axis',
                // similar to tooltip.callbacks.label
                formatter: function (params) {
                    // params is an array when trigger: 'axis'
                    if (Array.isArray(params)) {
                        return params
                            .map((p) => `${p.seriesName}: ${p.value} kWh`)
                            .join('<br/>')
                    }
                    // fallback for trigger: 'item'
                    return `${params.seriesName}: ${params.value} kWh`
                },
            },

            series: datasets.map((ds) => ({
                name: ds.label, // dataset.label
                type: 'line',
                data: ds.data, // dataset.data
                // you can map more styling from ds if needed (color, lineStyle, etc.)
            })),

            // animation config (timing is up to you)
            animation: true,
        }

        return option
    })
    const drawChart = () => {}
    const drawUsageChart = () => {}
    const onNewPlan = (plan: Plan | null) => {
        if (!plan) {
            planModelOpen.value = false
            editingPlan.value = null
            return
        }

        if (editingPlan.value) {
            // update existing plan
            const index = plans.value.findIndex(
                (p) => p.name === editingPlan.value!.name,
            )
            if (index !== -1) {
                plans.value[index] = plan
            }
        } else {
            // add new plan
            plans.value.push(plan)
        }
        planModelOpen.value = false
        editingPlan.value = null
        redraw()
    }

    const updateVisible = (plan: Plan) => {
        plan.visible = !plan.visible
        redraw()
    }

    const onEditPlan = (plan: Plan) => {
        editingPlan.value = { ...plan }
        planModelOpen.value = true
    }

    const formatCurrency = (
        value: number,
        maximumFractionDigits: number = 4,
    ) => {
        return new Intl.NumberFormat('en-NZ', {
            style: 'currency',
            currency: 'NZD',
            maximumFractionDigits,
            minimumFractionDigits: maximumFractionDigits,
        }).format(value)
    }
    const redraw = () => {
        drawChart()
        drawUsageChart()
    }
    onMounted(() => {
        drawChart()
        drawUsageChart()
    })
</script>
<template>
    <div class="pane sticky top-0 grid-cols-4 md:grid">
        <div class="p-2">
            <h2
                class="box-primary label-primary border-b-2 pb-2 pl-2 text-lg font-medium"
            >
                Power Plans: {{ plans.length }}
            </h2>
            <UiControlsAccordion
                v-for="plan in plans"
                :key="plan.name"
                :label="plan.name"
                class="box-primary border-b last:border-b-0"
            >
                <template #label>
                    <h3 class="col-span-4 flex grow items-center py-2">
                        <span class="label-primary pl-2 font-medium">
                            {{ plan.name }}
                        </span>
                        <span class="ml-auto mr-2 text-sm font-normal"
                            >Est:
                            {{
                                formatCurrency(
                                    costMatrix.find(
                                        (entry) =>
                                            entry.plan.name === plan.name,
                                    )?.totalCost || 0,
                                    2,
                                )
                            }}/mo
                        </span>

                        <ControlsCheckbox
                            title="Show/Hide Plan"
                            class="block"
                            :model-value="plan.visible"
                            @update:model-value="updateVisible(plan)"
                        />
                    </h3>
                </template>
                <div
                    class="box-secondary grid w-full grid-cols-[3fr_1fr] items-center gap-1 border-y p-2 pl-4 text-sm"
                >
                    <div>Daily Charge:</div>
                    <div class="text-right">
                        {{ formatCurrency(plan.dailyCharge) }}
                    </div>
                    <div>Peak Rate:</div>
                    <div class="text-right">
                        {{ formatCurrency(plan.peakRate) }}
                    </div>
                    <div>Off-Peak Rate:</div>
                    <div class="text-right">
                        {{ formatCurrency(plan.offPeakRate) }}
                    </div>
                    <div>Weekend Peak Rate:</div>
                    <div class="text-right">
                        {{ formatCurrency(plan.weekendPeakRate) }}
                    </div>
                    <div>Weekend Off-Peak Rate:</div>
                    <div class="text-right">
                        {{ formatCurrency(plan.weekendOffPeakRate) }}
                    </div>
                </div>
                <div class="col-span-3 pb-4 pl-4 text-xs">
                    <h3 class="label-primary py-2 font-semibold">
                        Off-Peak Hours:
                        {{ plan.offPeakHours.length || '(None)' }}
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="hour in plan.offPeakHours"
                            :key="`off-peak-hour-${plan.name}-${hour}`"
                            class="pane-secondary rounded-full px-2 py-1"
                            >{{ hour % 12 || 12 }}:00{{
                                hour < 12 ? 'am' : 'pm'
                            }}</span
                        >
                    </div>
                </div>
                <div class="box-secondary border-y py-2 text-right">
                    <ButtonsIcon
                        :icon="mdiPencil"
                        class="mr-2"
                        variant="primary"
                        size="sm"
                        @click="onEditPlan(plan)"
                    />
                    <ButtonsIcon
                        :icon="mdiTrashCanOutline"
                        class="ml-2"
                        variant="error"
                        size="sm"
                        @click="removePlan(plan)"
                    />
                </div>
            </UiControlsAccordion>
            <div
                class="box-warning pane-warning my-4 rounded border p-1 text-sm md:p-4"
            >
                Please note that this is an estimation tool only. The default
                plans are for reference and may not reflect actual rates. Please
                adjust the plans and usage profiles to match your specific
                situation for more accurate estimations.
            </div>
            <div class="pt-4 text-right">
                <ButtonsBase variant="primary" type="submit" @click="addPlan"
                    >Add Plan</ButtonsBase
                >
            </div>
        </div>
        <div class="col-span-3 p-2">
            <div class="box-primary rounded border">
                <div class="pane-primary rounded py-2 pl-2">
                    Usage profile - please adjust accordingly to your power
                    routine
                    <ButtonsIcon
                        :icon="mdiPencil"
                        size="sm"
                        variant="primary"
                        @click="usageModalOpen = true"
                    />
                </div>
                <div class="h-32 min-h-[25dvh] w-full p-1 md:p-4">
                    <!-- <canvas ref="usageCanvasRef" class="h-full w-full"></canvas> -->
                    <UiChartsApacheEchart
                        :option="consumptionChartOption"
                        class="h-full w-full"
                    />
                </div>
            </div>
            <h2 class="label-primary mt-4 py-2 text-center text-xl">
                Estimated Cost
            </h2>
            <div class="relative h-[50dvh] w-full rounded py-2 md:px-4 lg:px-8">
                <!-- <div
                    id="usage-chart"
                    ref="chartDivRef"
                    class="h-full w-full"
                ></div> -->
                <UiChartsApacheEchart
                    :option="usageChartOption"
                    class="h-full w-full"
                />
            </div>
        </div>
        <Teleport to="#teleports">
            <PowerEstimatorUsageDialog
                v-model:open="usageModalOpen"
                :model-value="dailyUsages"
                @update:model-value="
                    (val) => {
                        dailyUsages = val
                        redraw()
                    }
                "
            />
            <OverlaysDialog
                v-model="planModelOpen"
                :title="editingPlan ? 'Edit Plan' : 'Add Plan'"
                class="z-20"
            >
                <PowerEstimatorPlanForm
                    id="plan-form"
                    class="max-h-full max-w-[800px] overflow-y-auto px-2 md:max-h-[80dvh]"
                    :model-value="editingPlan"
                    @update:model-value="onNewPlan"
                />
                <template #buttons>
                    <div class="pt-4">
                        <ButtonsBase
                            variant="secondary"
                            class="mr-2"
                            @click="planModelOpen = false"
                            >Cancel</ButtonsBase
                        >

                        <ButtonsBase
                            variant="primary"
                            type="submit"
                            form="plan-form"
                            >{{ editingPlan ? 'Update' : 'Add' }}</ButtonsBase
                        >
                    </div>
                </template>
            </OverlaysDialog>
        </Teleport>
    </div>
</template>
