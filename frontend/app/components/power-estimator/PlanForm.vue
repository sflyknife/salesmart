<script setup lang="ts">
    import type { Plan } from '~/types/powerEstimator'
    const initialData: Plan = {
        name: 'New power plan',
        dailyCharge: 3,
        peakRate: 0.33,
        offPeakRate: 0.28,
        weekendPeakRate: 0.33,
        weekendOffPeakRate: 0.28,
        offPeakHours: [],
        visible: true,
    }

    const plan = defineModel<Plan | null>({
        required: true,
    })
    const draft = ref(plan.value || initialData)
    watch(plan, (newVal) => {
        draft.value = newVal || initialData
    })

    const onSubmit = () => {
        plan.value = { ...draft.value }
    }
</script>
<template>
    <form name="power-plan-form" class="text-sm" @submit.prevent="onSubmit">
        <div
            class="grid grid-cols-[1fr_2fr] md:grid-cols-[1fr_2fr_1fr_2fr] gap-4 py-4 mb-2 border-y box-secondary items-center w-full"
        >
            <label class="block">Plan Name:</label>
            <ControlsInput v-model="draft.name" type="text" class="" required />
            <label class="block" for="daily-charge"> Daily Charge: </label>
            <ControlsInput
                id="daily-charge"
                v-model.number="draft.dailyCharge"
                class=""
                type="number"
                step="0.0001"
            />
            <label class="block" for="peak-rate"> Peak Rate: </label>
            <ControlsInput
                id="peak-rate"
                v-model.number="draft.peakRate"
                class=""
                type="number"
                step="0.0001"
            />
            <label class="block" for="off-peak-rate"> Off-Peak Rate: </label>
            <ControlsInput
                id="off-peak-rate"
                v-model.number="draft.offPeakRate"
                class=""
                type="number"
                step="0.0001"
            />
            <label class="block" for="weekend-peak-rate">
                Weekend Peak Rate:
            </label>
            <ControlsInput
                id="weekend-peak-rate"
                v-model.number="draft.weekendPeakRate"
                class=""
                type="number"
                step="0.0001"
            />
            <label class="block" for="weekend-off-peak">
                Weekend Off-Peak Rate:
            </label>
            <ControlsInput
                id="weekend-off-peak"
                v-model.number="draft.weekendOffPeakRate"
                class=""
                type="number"
                step="0.0001"
            />
        </div>
        Off-Peak Hours:
        <div class="grid grid-cols-4 md:grid-cols-6 gap-2">
            <label
                v-for="h in Array.from({ length: 24 }, (_, i) => i)"
                :key="`hour-${h}`"
                class="block align-middle"
            >
                <ControlsCheckbox
                    :id="`off-peak-hour-${h}`"
                    :name="`off-peak-hour-${h}`"
                    :model-value="draft.offPeakHours.includes(h)"
                    class="align-middle"
                    @update:model-value="
                        (val) => {
                            console.log('checked hour', h, val)
                            draft.offPeakHours = draft.offPeakHours.filter(
                                (hour) => hour !== h,
                            )
                            if (val) {
                                draft.offPeakHours.push(h)
                            }
                        }
                    "
                />
                {{ h % 12 || 12 }}:00{{ h >= 12 ? 'PM' : 'AM' }}
            </label>
        </div>
    </form>
</template>
