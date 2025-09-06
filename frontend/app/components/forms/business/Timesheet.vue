<script setup lang="ts">
    import type { TimesheetInput } from '~~/graphql/types'
    import dayjs from 'dayjs'

    type ModelType = TimesheetInput & { id: number }

    const initialValue: TimesheetInput = {
        servicedAt: dayjs().startOf('d').valueOf(),
        startedAt: 0,
        finishedAt: dayjs().startOf('minutes').valueOf(),
        unbillableMinutes: 0,
        invoicedAt: null,
        paidAt: null,
        notes: '',
        clientId: 0,
        serviceId: 0,
    }

    const props = defineProps<{
        timesheet?: ModelType | null
    }>()

    const data = ref<TimesheetInput>(props.timesheet || initialValue)
    console.log('props timesheet', props.timesheet, data.value)

    const emit = defineEmits<{
        submit: [TimesheetInput]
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
        }
        if (data.value.startedAt < data.value.servicedAt) {
            errors.value = {
                ...errors.value,
                startedAt: 'Started At must be after Entered At',
            }
        }
        if (data.value.finishedAt && data.value.startedAt) {
            if (data.value.finishedAt < data.value.startedAt) {
                errors.value = {
                    ...errors.value,
                    finishedAt: 'Finished At must be after Started At',
                }
            }
        }
        if (data.value.clientId === 0) {
            errors.value = {
                ...errors.value,
                clientId: 'Client is required',
            }
        }
        if (data.value.serviceId === 0) {
            errors.value = {
                ...errors.value,
                serviceId: 'Service is required',
            }
        }
        if (Object.keys(errors.value).length) {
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

    const dateToTimestamp = (dateString: string) => {
        return dateString
            ? dayjs(dateString, 'YYYY-MM-DD').startOf('d').valueOf()
            : 0
    }
    const timestampToDate = (timestamp: number) => {
        return timestamp ? dayjs(timestamp).format('YYYY-MM-DD') : ''
    }

    watch(
        () => props.timesheet,
        (val, old) => {
            console.log('props timesheet changed', { val, old })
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
                :value="data.servicedAt ? fromTimestamp(data.servicedAt) : ''"
                type="datetime-local"
                name="servicedAt"
                required
                class="rounded"
                :error="errors.servicedAt"
                @update:model-value="
                    (val: string) => {
                        data.servicedAt = toTimestamp(val)
                    }
                "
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
                type="datetime-local"
                name="startedAt"
                required
                class="rounded"
                :error="errors.startedAt"
                @update:model-value="
                    (val: string) => {
                        data.startedAt = toTimestamp(val)
                    }
                "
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
                type="datetime-local"
                name="finishedAt"
                class="rounded"
                :error="errors.finishedAt"
                @update:model-value="
                    (val: string) => {
                        data.finishedAt = toTimestamp(val)
                    }
                "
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
            <label class="label-primary" for="invoiced">Invoiced</label>
            <ButtonsToggle
                :model-value="data.invoicedAt"
                name="invoiced"
                rounded
                @update:model-value="
                    (val: boolean) => {
                        data.invoicedAt = val
                            ? dayjs().startOf('day').valueOf()
                            : null
                    }
                "
            />
            <template v-if="data.invoicedAt">
                <label class="label-primary" for="invoicedAt"
                    >Invoiced Date</label
                >
                <ControlsInput
                    id="invoicedAt"
                    :model-value="
                        data.invoicedAt ? timestampToDate(data.invoicedAt) : ''
                    "
                    type="date"
                    name="invoicedAt"
                    class="rounded"
                    :error="errors.invoicedAt"
                    @update:model-value="
                        (val: string) => {
                            data.invoicedAt = val ? dateToTimestamp(val) : null
                        }
                    "
                />
            </template>
            <div
                v-if="errors.invoicedAt"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.invoicedAt }}
            </div>
            <label class="label-primary" for="paid">Paid</label>
            <ButtonsToggle
                :model-value="data.paidAt"
                name="paid"
                rounded
                @update:model-value="
                    (val: boolean) => {
                        data.paidAt = val
                            ? dayjs().startOf('day').valueOf()
                            : null
                    }
                "
            />
            <template v-if="data.paidAt">
                <label class="label-primary" for="paidAt">Paid Date</label>
                <ControlsInput
                    id="paidAt"
                    :model-value="
                        data.paidAt ? timestampToDate(data.paidAt) : ''
                    "
                    type="date"
                    name="paidAt"
                    class="rounded"
                    :error="errors.paidAt"
                    @update:model-value="
                        (val: string) => {
                            data.paidAt = val ? dateToTimestamp(val) : null
                        }
                    "
                />
                <div
                    v-if="errors.paidAt"
                    class="label-error text-sm text-right col-span-2"
                >
                    {{ errors.paidAt }}
                </div>
            </template>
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
