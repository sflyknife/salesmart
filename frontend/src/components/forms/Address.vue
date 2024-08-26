<script setup lang="ts">
    import type { AddressType } from '~/types/address'
    import type { AddressFragment } from '~~/graphql/fragments/address-fragment.hook'

    const props = defineProps<{
        name: string // Form name is required for input id prefix
        address?: AddressFragment | null
        withTitle?: boolean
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

    defineExpose({
        getFormData: () => {
            return data.value
        },
    })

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
    <form :name="name" @submit.prevent="onSubmit">
        <FormsAddressFields
            v-model="data"
            :with-title="withTitle"
            class="form-field gap-2"
            :name="name"
        />
    </form>
</template>
