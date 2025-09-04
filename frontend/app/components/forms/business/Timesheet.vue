<script setup lang="ts">
    import type { TimesheetCreateInput } from '~~/graphql/types'
    import dayjs from 'dayjs'

    type ModelType = TimesheetCreateInput & { id?: number }

    const initialValue: ModelType = {
        id: 0,
        servicedAt: dayjs().startOf('d').valueOf(),
        startedAt: 0,
        finishedAt: dayjs().startOf('minutes').valueOf(),
        unbillableMinutes: 0,
        invoicedAt: 0,
        paidAt: 0,
        notes: '',
        clientId: 0,
        serviceId: 0,
    }

    const props = defineProps<{
        timesheet: ModelType | null
    }>()

    const data = ref<ModelType>(props.timesheet || initialValue)

    const emit = defineEmits<{
        submit: [ModelType]
    }>()

    const errors = shallowRef<{
        [key: string]: string
    }>({})

    const onSubmit = (e: Event) => {
        const form = e.target as HTMLFormElement
        errors.value = {}
        if (!form.checkValidity()) {
            const elements = form.elements
            for (const key in elements) {
                const element = elements[key] as HTMLInputElement
                if (!element.checkValidity?.()) {
                    errors.value = {
                        ...errors.value,
                        [element.name]: element.validationMessage,
                    }
                }
            }
            return
        }
        if (data.value.finishedAt && data.value.startedAt) {
            if (data.value.finishedAt < data.value.startedAt) {
                errors.value = {
                    ...errors.value,
                    finishedAt: 'Finished At must be after Started At',
                }
                return
            }
        }
        if (data.value.clientId === 0) {
            errors.value = {
                ...errors.value,
                clientId: 'Client is required',
            }
            return
        }
        if (data.value.serviceId === 0) {
            errors.value = {
                ...errors.value,
                serviceId: 'Service is required',
            }
            return
        }

        emit('submit', data.value)
    }

    const fromTimestamp = (timestamp: number) => {
        return timestamp ? dayjs(timestamp).format('YYYY-MM-DD HH:mm:ss') : ''
    }
    const toTimestamp = (dateString: string) => {
        return dateString ? dayjs(dateString).valueOf() : 0
    }

    watch(
        () => props.timesheet,
        (val) => {
            data.value = val || initialValue
        },
    )
</script>

<template>
    <form name="timesheet-create" novalidate @submit.prevent="onSubmit">
        <div class="form-field gap-2">
            <label class="label-primary" for="enteredAt">Entered At*</label>
            <ControlsInput
                id="servicedAt"
                :model-value="
                    data.servicedAt ? fromTimestamp(data.servicedAt) : ''
                "
                :update:model-value="
                    (val: string) => {
                        data.servicedAt = toTimestamp(val)
                    }
                "
                type="datetime-local"
                name="servicedAt"
                required
                class="rounded"
                :error="errors.servicedAt"
            />
            <div
                v-if="errors.servicedAt"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.servicedAt }}
            </div>

            <label class="label-primary" for="startedAt">Started At*</label>
            <ControlsInput
                id="startedAt"
                :model-value="
                    data.startedAt ? fromTimestamp(data.startedAt) : ''
                "
                :update:model-value="
                    (val: string) => {
                        data.startedAt = toTimestamp(val)
                    }
                "
                type="datetime-local"
                name="startedAt"
                required
                class="rounded"
                :error="errors.startedAt"
            />
            <div
                v-if="errors.startedAt"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.startedAt }}
            </div>

            <label class="label-primary" for="finishedAt">Finished At</label>
            <ControlsInput
                id="finishedAt"
                :model-value="
                    data.finishedAt ? fromTimestamp(data.finishedAt) : ''
                "
                :update:model-value="
                    (val: string) => {
                        data.finishedAt = toTimestamp(val)
                    }
                "
                type="datetime-local"
                name="finishedAt"
                class="rounded"
                :error="errors.finishedAt"
            />
            <div
                v-if="errors.finishedAt"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.finishedAt }}
            </div>

            <label class="label-primary" for="unbillableMinutes"
                >Unbillable Minutes</label
            >
            <ControlsInput
                id="unbillableMinutes"
                v-model="data.unbillableMinutes"
                type="number"
                name="unbillableMinutes"
                class="rounded"
                :error="errors.unbillableMinutes"
                placeholder="Eg. 15"
            />
            <div
                v-if="errors.unbillableMinutes"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.unbillableMinutes }}
            </div>

            <label class="label-primary" for="invoicedAt">Invoiced At</label>
            <ControlsInput
                id="invoicedAt"
                :model-value="
                    data.invoicedAt ? fromTimestamp(data.invoicedAt) : ''
                "
                :update:model-value="
                    (val: string) => {
                        data.invoicedAt = toTimestamp(val)
                    }
                "
                type="datetime-local"
                name="invoicedAt"
                class="rounded"
                :error="errors.invoicedAt"
            />
            <div
                v-if="errors.invoicedAt"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.invoicedAt }}
            </div>

            <label class="label-primary" for="paidAt">Paid At</label>
            <ControlsInput
                id="paidAt"
                :model-value="
                    data.paidAt ? new Date(data.paidAt).toString() : ''
                "
                :update:model-value="
                    (val: string) => {
                        data.paidAt = val ? new Date(val).getTime() : 0
                    }
                "
                type="datetime-local"
                name="paidAt"
                class="rounded"
                :error="errors.paidAt"
            />
            <div
                v-if="errors.paidAt"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.paidAt }}
            </div>

            <label class="label-primary" for="notes">Notes</label>
            <ControlsTextarea
                id="notes"
                v-model="data.notes"
                name="notes"
                class="rounded"
                :error="errors.notes"
                placeholder="Add any notes here..."
            />
            <div
                v-if="errors.notes"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.notes }}
            </div>

            <label class="label-primary" for="clientId">Client*</label>
            <ControlsClientSelect
                id="clientId"
                v-model="data.clientId"
                name="clientId"
                required
                class="rounded"
                :error="errors.clientId"
            />
            <div
                v-if="errors.clientId"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.clientId }}
            </div>

            <label class="label-primary" for="serviceId">Service*</label>
            <ControlsServiceSelect
                id="serviceId"
                v-model="data.serviceId"
                name="serviceId"
                required
                class="rounded"
                :error="errors.serviceId"
            />
            <div
                v-if="errors.serviceId"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.serviceId }}
            </div>
        </div>
    </form>
</template>
