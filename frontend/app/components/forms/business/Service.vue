<script setup lang="ts">
    import { ServiceUnit, type ServiceInput } from '~~/graphql/types'
    type ModelType = ServiceInput & { id?: number }

    const initialValue: ModelType = {
        id: 0,
        title: '',
        description: '',
        rate: 0,
        taxInclusive: false,
        taxCodeId: 0,
        unit: ServiceUnit.Hour,
    }

    const props = defineProps<{
        service: ModelType | null
    }>()

    const data = ref<ModelType>(props.service || initialValue)

    const emit = defineEmits<{
        submit: [ModelType]
    }>()

    const errors = shallowRef<{
        [key: string]: string
    }>({})

    const onSubmit = (e: Event) => {
        const form = e.target as HTMLFormElement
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
        emit('submit', data.value)
    }

    // Enum options for the ServiceUnit field
    const serviceUnits = [ServiceUnit.Hour, ServiceUnit.Each]
    watch(
        () => props.service,
        (val) => {
            data.value = val || initialValue
        },
    )
</script>

<template>
    <form name="service-create" novalidate @submit.prevent="onSubmit">
        <div class="form-field gap-2">
            <label class="label-primary" for="title">Title*</label>
            <ControlsInput
                id="title"
                v-model="data.title"
                type="text"
                name="title"
                required
                class="rounded"
                :error="errors.title"
                placeholder="Eg. Web Development"
            />
            <div
                v-if="errors.title"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.title }}
            </div>

            <label class="label-primary" for="description">Description</label>
            <ControlsInput
                id="description"
                v-model="data.description"
                type="text"
                name="description"
                class="rounded"
                :error="errors.description"
                placeholder="Eg. Full-stack web development services"
            />
            <div
                v-if="errors.description"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.description }}
            </div>

            <label class="label-primary" for="rate">Rate*</label>
            <ControlsMoneyInput
                id="rate"
                v-model="data.rate"
                name="rate"
                required
                class="rounded"
                :error="errors.rate"
                placeholder="Eg. 100.00"
            />
            <div
                v-if="errors.rate"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.rate }}
            </div>

            <label class="label-primary" for="taxInclusive"
                >Tax Inclusive*</label
            >
            <ControlsCheckbox
                id="taxInclusive"
                v-model="data.taxInclusive"
                name="taxInclusive"
                required
                :error="errors.taxInclusive"
                value="1"
            />
            <div
                v-if="errors.taxInclusive"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.taxInclusive }}
            </div>

            <label class="label-primary" for="taxCodeId">Tax Code ID*</label>
            <ControlsTaxCodeSelect
                id="taxCodeId"
                v-model="data.taxCodeId"
                name="taxCodeId"
                required
                class="rounded"
                :error="errors.taxCodeId"
                placeholder="Select a tax code"
            />
            <div
                v-if="errors.taxCodeId"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.taxCodeId }}
            </div>

            <label class="label-primary" for="unit">Unit*</label>
            <ControlsSelect
                v-model="data.unit"
                name="unit"
                class="rounded"
                required
                :error="errors.unit"
            >
                <option value="" disabled>Select a unit</option>
                <option v-for="unit in serviceUnits" :key="unit" :value="unit">
                    {{ unit }}
                </option>
            </ControlsSelect>
            <div
                v-if="errors.unit"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.unit }}
            </div>
        </div>
    </form>
</template>
