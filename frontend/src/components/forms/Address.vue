<script setup lang="ts">
    import type { AddressType } from '~/types/address'
    import type { AddressFragment } from '~~/graphql/fragments/address-fragment.hook'

    const props = defineProps<{
        name: string // Form name is required for input id prefix
        address?: AddressFragment
    }>()
    const initialData = {
        title: '',
        address1: '',
        address2: '',
        city: '',
        suburb: '',
        region: '',
        postcode: '',
    }
    const data = shallowRef<AddressType>(initialData)

    const emit = defineEmits<{
        submit: [AddressType]
    }>()

    const onSubmit = () => {
        emit('submit', data.value)
    }

    watch(
        () => props.address,
        (addr) => {
            data.value = addr
                ? {
                      title: addr.title,
                      address1: addr.address1,
                      address2: addr.address2,
                      city: addr.city,
                      suburb: addr.suburb,
                      region: addr.region,
                      postcode: addr.postcode,
                  }
                : { ...initialData }
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <form :name="name" class="form-field gap-2" @submit.prevent="onSubmit">
        <label :for="`${name}-title`" class="label-primary">Title*</label>
        <ControlsInput
            :id="`${name}-title`"
            v-model="data.title"
            type="text"
            required
            size="sm"
            class="rounded"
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
        <label :for="`${name}-city`" class="label-primary">City*</label>
        <ControlsInput
            :id="`${name}-city`"
            v-model="data.city"
            class="rounded"
            type="text"
            required
            size="sm"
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
        <label :for="`${name}-region`" class="label-primary">Region</label>
        <ControlsInput
            :id="`${name}-region`"
            v-model="data.region"
            class="rounded"
            type="text"
            required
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
    </form>
</template>
