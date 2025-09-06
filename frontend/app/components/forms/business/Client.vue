<script setup lang="ts">
    import type { ClientFragment } from '~~/graphql/fragments/client-fragment.hook'
    const props = defineProps<{
        client?: ClientFragment | null
    }>()
    const initialValue: ClientFragment = {
        id: 0,
        title: '',
        businessName: '',
        contactName: '',
        email: '',
        phone: '',
    }
    const data = ref<ClientFragment>(props.client || initialValue)

    const emit = defineEmits<{
        submit: [ClientFragment]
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

    watch(
        () => props.client,
        (val) => {
            data.value = val || initialValue
        },
    )
</script>

<template>
    <form name="client-create" @submit.prevent="onSubmit">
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
                placeholder="Eg. Acme Corp"
            />
            <div
                v-if="errors.title"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.title }}
            </div>
            <label for="businessName" class="label-primary"
                >Business Name*</label
            >
            <ControlsInput
                id="businessName"
                v-model="data.businessName"
                type="text"
                name="businessName"
                required
                class="rounded"
                :error="errors.businessName"
                placeholder="Eg. Acme Corp"
            />
            <div
                v-if="errors.businessName"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.businessName }}
            </div>
            <label class="label-primary" for="contactName">Contact Name*</label>
            <ControlsInput
                id="contactName"
                v-model="data.contactName"
                type="text"
                name="contactName"
                class="rounded"
                :error="errors.contactName"
                placeholder="Eg. John Doe"
                required
            />
            <div class="label-error text-sm text-right col-span-2">
                {{ errors.contactName }}
            </div>
            <label class="label-primary" for="email">Email*</label>
            <ControlsInput
                id="email"
                v-model="data.email"
                type="email"
                name="email"
                required
                class="rounded"
                :error="errors.email"
                placeholder="Eg. contact@acme.com"
            />
            <div
                v-if="errors.email"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.email }}
            </div>

            <label class="label-primary" for="phone">Phone</label>
            <ControlsInput
                id="phone"
                v-model="data.phone"
                type="tel"
                name="phone"
                class="rounded"
                :error="errors.phone"
                placeholder="Eg. 123-456-7890"
            />
            <div
                v-if="errors.phone"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.phone }}
            </div>
        </div>
    </form>
</template>
