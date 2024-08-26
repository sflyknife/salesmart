<script setup lang="ts">
    import type { AddressType } from '~/types/address'
    defineProps<{
        name: string
        withTitle?: boolean
    }>()
    const data = defineModel<AddressType>({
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
</script>
<template>
    <div>
        <label
            :for="`${name}-title`"
            class="label-primary"
            :class="{
                hidden: !withTitle,
            }"
            >Title</label
        >
        <ControlsInput
            :id="`${name}-title`"
            v-model="data.title"
            type="text"
            size="sm"
            class="rounded"
            :class="{
                hidden: !withTitle,
            }"
        />

        <label :for="`${name}-address1`" class="label-primary"
            >Address 1*</label
        >
        <ControlsInput
            :id="`${name}-address1`"
            v-model="data.address1"
            type="text"
            required
            size="sm"
            class="rounded"
        />
        <label :for="`${name}-address2`" class="label-primary">Address 2</label>
        <ControlsInput
            :id="`${name}-address2`"
            v-model="data.address2"
            type="text"
            size="sm"
            class="rounded"
        />
        <label :for="`${name}-suburb`" class="label-primary">Suburb*</label>
        <ControlsInput
            :id="`${name}-suburb`"
            v-model="data.suburb"
            class="rounded"
            type="text"
            required
            size="sm"
        />
        <label :for="`${name}-city`" class="label-primary">City*</label>
        <ControlsInput
            :id="`${name}-city`"
            v-model="data.city"
            class="rounded"
            type="text"
            required
            size="sm"
        />
        <label :for="`${name}-region`" class="label-primary">Region</label>
        <ControlsInput
            :id="`${name}-region`"
            v-model="data.region"
            class="rounded"
            type="text"
            size="sm"
        />
        <label :for="`${name}-postcode`" class="label-primary">Postcode*</label>
        <ControlsInput
            :id="`${name}-postcode`"
            v-model="data.postcode"
            class="rounded"
            type="text"
            required
            size="sm"
        />
    </div>
</template>
