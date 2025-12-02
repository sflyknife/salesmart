<script setup lang="ts">
    const props = defineProps<{
        label: string
        variant?: 'primary' | 'secondary' | 'danger'
    }>()

    const usage = defineModel<Record<number, number>>({
        required: true,
    })

    const updateUsage = (hour: number, value: number) => {
        usage.value = {
            ...usage.value,
            [hour]: value,
        }
    }
    const boxClass = computed(() => {
        switch (props.variant) {
            case 'primary':
                return 'box-primary'
            case 'danger':
                return 'box-error'
            case 'secondary':
            default:
                return 'box-secondary'
        }
    })
    const paneClass = computed(() => {
        switch (props.variant) {
            case 'primary':
                return 'pane-primary'
            case 'danger':
                return 'pane-error'
            case 'secondary':
            default:
                return 'pane-secondary'
        }
    })
</script>
<template>
    <div>
        <div
            class="rounded-t border border-b-0 px-2 py-1 font-medium"
            :class="[paneClass, boxClass]"
        >
            {{ label }}
        </div>
        <div
            class="grid grid-cols-2 items-center gap-x-4 rounded-b border border-t-0 p-2 md:grid-cols-4 lg:grid-cols-6"
            :class="boxClass"
        >
            <div
                v-for="(val, h) of usage"
                :key="`usage-${label}-${h}`"
                class="mb-2 grid grid-cols-3 items-center"
            >
                <label
                    :for="`usage-${label}-${h}`"
                    class="block pr-2 text-right text-sm"
                    >{{ h % 12 || 12 }}:00 {{ h < 12 ? 'AM' : 'PM' }}</label
                >
                <ControlsInput
                    :id="`usage-${label}-${h}`"
                    size="sm"
                    type="number"
                    step="0.01"
                    min="0"
                    required
                    class="col-span-2 rounded"
                    :model-value="val"
                    :variant="variant === 'danger' ? 'secondary' : variant"
                    @update:model-value="
                        (newVal) => {
                            updateUsage(Number(h), Number(newVal))
                        }
                    "
                />
            </div>
        </div>
    </div>
</template>
