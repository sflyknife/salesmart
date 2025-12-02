<script setup lang="ts">
    import type { DailyUsage, DayName } from '~/types/powerEstimator'
    const days: DayName[] = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']

    const dailyUsages = defineModel<DailyUsage[]>({
        required: true,
    })

    const simpleView = ref(false)
    const draftUsages = ref([...dailyUsages.value])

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
    watch(dailyUsages, (newVal) => {
        draftUsages.value = [...newVal]
    })
</script>
<template>
    <OverlaysDialog v-model="open" title="Update usage" class="z-50" closable>
        <form
            id="usage-form"
            class="max-h-[calc(90dvh-40px)] w-full overflow-y-auto px-1 md:max-h-[80dvh] md:w-[80vw] md:px-4"
            @submit.prevent="onSubmit"
        >
            <div>
                <ButtonsToggle v-model="simpleView" rounded /> Weekdays/Weekends
                only
            </div>
            <template v-if="simpleView">
                <PowerEstimatorHourlyUsage
                    :key="draftUsages[0]!.day"
                    v-model="draftUsages[0]!.hourlyUsage"
                    class="box-secondary p-1 md:mb-2 md:p-2"
                    label="Weekdays"
                />
                <PowerEstimatorHourlyUsage
                    :key="draftUsages[5]!.day"
                    v-model="draftUsages[5]!.hourlyUsage"
                    class="box-secondary p-1 md:mb-2 md:p-2"
                    label="Weekends"
                />
            </template>
            <template v-else>
                <PowerEstimatorHourlyUsage
                    v-for="d in draftUsages"
                    :key="d.day"
                    v-model="d.hourlyUsage"
                    class="box-secondary p-1 md:mb-2 md:p-2"
                    :label="d.day"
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
