<script setup lang="ts">
    import type { DailyUsage, DayName } from '~/types/powerEstimator'
    const days: DayName[] = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']

    const dailyUsages = defineModel<DailyUsage[]>({
        required: true,
    })

    const simpleView = ref(false)
    const draftUsages = ref([...dailyUsages.value])
    const draftReplace = ref<{ from: number; to: number }>({
        from: 0,
        to: 0.5,
    })

    const quickReplace = () => {
        const from = draftReplace.value.from
        const to = draftReplace.value.to
        draftUsages.value = draftUsages.value.map((d) => {
            const newHourlyUsage: Record<number, number> = {}
            Object.entries(d.hourlyUsage).forEach(([hourStr, value]) => {
                const hour = Number(hourStr)
                if (value === from) {
                    newHourlyUsage[hour] = to
                } else {
                    newHourlyUsage[hour] = value
                }
            })
            return {
                ...d,
                hourlyUsage: newHourlyUsage,
            }
        })
    }

    const open = defineModel<boolean>('open', {
        default: false,
    })
    const onSubmit = () => {
        // Emit updated usages
        if (simpleView.value) {
            // Update all weekdays
            const weekdayUsage = draftUsages.value[0]!
            const weekendUsage = draftUsages.value[5]!
            draftUsages.value = draftUsages.value.map((u, i) => {
                if (i < 5) {
                    return {
                        day: days[i] as DayName,
                        hourlyUsage: {
                            ...weekdayUsage.hourlyUsage,
                        },
                    }
                }
                return {
                    day: days[i] as DayName,
                    hourlyUsage: {
                        ...weekendUsage.hourlyUsage,
                    },
                }
            })
            dailyUsages.value = [...draftUsages.value]
        } else {
            dailyUsages.value = draftUsages.value.map((u, i) => ({
                ...u,
                day: days[i] as DayName,
            }))
        }
        open.value = false
    }
    const updateQuickReplace = () => {
        const newVal = dailyUsages.value
        if (!newVal) return
        const usageCounts: Record<number, number> = {}
        Object.values(newVal).forEach((d) => {
            Object.values(d.hourlyUsage).forEach((v) => {
                usageCounts[v] = (usageCounts[v] || 0) + 1
            })
        })
        let maxCount = 0
        let mostUsedValue = 0
        Object.entries(usageCounts).forEach(([valueStr, count]) => {
            const value = Number(valueStr)
            if (count > maxCount) {
                maxCount = count
                mostUsedValue = value
            }
        })
        draftReplace.value.from = mostUsedValue
    }
    updateQuickReplace()

    watch(dailyUsages, (newVal) => {
        draftUsages.value = [...newVal]
        updateQuickReplace()
    })
</script>
<template>
    <OverlaysDialog v-model="open" title="Update usage" class="z-50" closable>
        <form
            id="usage-form"
            class="max-h-[calc(90dvh-40px)] w-full overflow-y-auto px-1 md:max-h-[80dvh] md:w-[80vw] md:px-4"
            @submit.prevent="onSubmit"
        >
            <div class="md:flex md:justify-between md:px-2">
                <span>
                    <ButtonsToggle v-model="simpleView" rounded />
                    Weekdays/Weekends only
                </span>
                <div class="space-x-2">
                    Quick replace all
                    <ControlsInput
                        v-model="draftReplace.from"
                        type="number"
                        size="sm"
                        step="0.01"
                        min="0"
                        class="w-16 rounded md:w-32"
                        rounded
                        required
                    />
                    kWh with
                    <ControlsInput
                        v-model="draftReplace.to"
                        type="number"
                        size="sm"
                        step="0.01"
                        min="0"
                        class="w-16 rounded md:w-32"
                        required
                    />
                    kWh
                    <ButtonsBase size="sm" type="button" @click="quickReplace"
                        >Replace</ButtonsBase
                    >
                </div>
            </div>
            <template v-if="simpleView">
                <PowerEstimatorHourlyUsage
                    :key="draftUsages[0]!.day"
                    v-model="draftUsages[0]!.hourlyUsage"
                    class="box-secondary p-1 md:mb-2 md:p-2"
                    label="Weekdays"
                    variant="primary"
                />
                <PowerEstimatorHourlyUsage
                    :key="draftUsages[5]!.day"
                    v-model="draftUsages[5]!.hourlyUsage"
                    class="box-secondary p-1 md:mb-2 md:p-2"
                    label="Weekends"
                    variant="danger"
                />
            </template>
            <template v-else>
                <PowerEstimatorHourlyUsage
                    v-for="(d, i) in draftUsages"
                    :key="d.day"
                    v-model="d.hourlyUsage"
                    class="box-secondary p-1 md:mb-2 md:p-2"
                    :label="d.day"
                    :variant="i < 5 ? 'primary' : 'danger'"
                />
            </template>
        </form>
        <template #buttons>
            <div class="pt-4">
                <ButtonsBase
                    variant="secondary"
                    class="mr-2"
                    @click="open = false"
                    >Cancel</ButtonsBase
                >

                <ButtonsBase variant="primary" type="submit" form="usage-form"
                    >Update</ButtonsBase
                >
            </div>
        </template>
    </OverlaysDialog>
</template>
