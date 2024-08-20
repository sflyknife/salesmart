<script setup lang="ts">
    import type { AddressType } from '~/types/address'

    defineProps<{
        name: string // Form name is required for input id prefix
    }>()
    const address = defineModel<AddressType>({
        default: {
            title: '',
            address1: '',
            address2: '',
            city: '',
            suburb: '',
            region: '',
            postcode: '',
        },
    })

    const emit = defineEmits<{
        submit: [AddressType]
    }>()

    const onSubmit = () => {
        emit('submit', address.value)
    }
</script>
<template>
    <form :name="name" class="form-field" @submit.prevent="onSubmit">
        <label :for="`${name}-title`">Title</label>
        <ControlsInput
            :id="`${name}-title`"
            v-model="address.title"
            type="text"
            required
        />
        <label :for="`${name}-address1`">Address line 1</label>
        <ControlsInput
            :id="`${name}-address1`"
            v-model="address.address1"
            type="text"
            required
        />
        <label :for="`${name}-address2`">Address line 2 (optional)</label>
        <ControlsInput
            :id="`${name}-address2`"
            v-model="address.address2"
            type="text"
        />
        <label :for="`${name}-city`">City</label>
        <ControlsInput
            :id="`${name}-city`"
            v-model="address.city"
            type="text"
            required
        />
        <label :for="`${name}-suburb`">Suburb</label>
        <ControlsInput
            :id="`${name}-suburb`"
            v-model="address.suburb"
            type="text"
            required
        />
        <label :for="`${name}-region`">Region</label>
        <ControlsInput
            :id="`${name}-region`"
            v-model="address.region"
            type="text"
            required
        />
        <label :for="`${name}-postcode`">Postcode</label>
        <ControlsInput
            :id="`${name}-postcode`"
            v-model="address.postcode"
            type="text"
            required
        />
    </form>
</template>
