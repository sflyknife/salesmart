<script setup lang="ts">
    import type { AddressType } from '~/types/address'
    defineProps<{
        address: AddressType
    }>()
</script>
<template>
    <div>
        <div v-if="address.title">
            <strong>{{ address.title }}</strong>
        </div>
        <div>{{ address.address1 }}</div>
        <div v-if="address.address2">
            <div>{{ address.address2 }}</div>
        </div>
        <div>
            {{ address.suburb }}
            {{
                !address.region || address.region === address.suburb
                    ? address.postcode
                    : ''
            }}
        </div>
        <div v-if="address.region && address.region !== address.suburb">
            <div>{{ address.region }} {{ address.postcode }}</div>
        </div>
    </div>
</template>
