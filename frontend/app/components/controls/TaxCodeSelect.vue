<script setup lang="ts">
    import { useTaxCodesQuery } from '~~/graphql/queries/tax-codes.hook'
    defineProps<{
        size?: 'sm' | 'md' | 'lg'
        variant?: 'primary' | 'secondary'
        error?: string | boolean
        borderless?: boolean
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
    <select
        :class="{
            border: !borderless,
            'p-1': size === 'sm',
            'p-2': size === 'md' || !size,
            'p-3': size === 'lg',
            'input-error': error,
            'input-primary': (variant === 'primary' || !variant) && !error,
            'input-secondary': variant === 'secondary' && !error,
        }"
        @change="onChange"
    >
        <option v-if="fetching" disabled>Loading...</option>
        <template v-else>
            <option v-if="!value || showEmpty" value="">Select Tax Code</option>
            <option
                v-for="taxCode in data?.taxCodes.data"
                :key="taxCode.id"
                :value="taxCode.id"
                :selected="taxCode.id === value"
            >
                {{ taxCode.title }}
            </option>
        </template>
    </select>
</template>
