<script setup lang="ts">
    defineProps<{
        label: string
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
</script>
<template>
    <div>
        <div
            class="pane-secondary px-2 rounded-t box-secondary border border-b-0 py-1"
        >
            {{ label }}
        </div>
        <div
            class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-x-4 items-center box-secondary border border-t-0 p-2 rounded-b"
        >
            <div
                v-for="(val, h) of usage"
                :key="`usage-${label}-${h}`"
                class="mb-2 grid grid-cols-3 items-center"
            >
                <label :for="`usage-${label}-${h}`" class="block"
                    >{{ h }}:00</label
                >
                <ControlsInput
                    :id="`usage-${label}-${h}`"
                    size="sm"
                    type="number"
                    step="0.01"
                    min="0"
                    required
                    class="col-span-2"
                    :model-value="val"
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
