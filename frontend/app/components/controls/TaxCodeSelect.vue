<script setup lang="ts">
    import { useTaxCodesQuery } from '~~/graphql/queries/tax-codes.hook'
    defineProps<{
        showEmpty?: boolean
    }>()

    const { data, fetching } = useTaxCodesQuery({
        requestPolicy: 'cache-and-network',
    })
    const value = defineModel<number>()
    const onChange = (e: Event) => {
        const target = e.target as HTMLSelectElement
        if (target.value) {
            value.value = Number(target.value) || 0
        }
    }
</script>
<template>
    <ControlsSelect v-model="value" @change="onChange">
        <option v-if="fetching" disabled>Loading...</option>
        <template v-else>
            <option v-if="!value || showEmpty" value="0">
                Select Tax Code
            </option>
            <option
                v-for="taxCode in data?.taxCodes.data"
                :key="taxCode.id"
                :value="taxCode.id"
                :selected="taxCode.id === value"
            >
                {{ taxCode.title }}
            </option>
        </template>
    </ControlsSelect>
</template>
