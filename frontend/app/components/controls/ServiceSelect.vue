<script setup lang="ts">
    import { useServicesQuery } from '~~/graphql/queries/services.hook'
    defineProps<{
        showEmpty?: boolean
    }>()

    const { data, fetching } = useServicesQuery({
        variables: {
            page: 1,
            first: 100, // Adjust as needed
        },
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
    <ControlsSelect :model-value="String(value)" @change="onChange">
        <option v-if="fetching" disabled>Loading...</option>
        <template v-else>
            <option v-if="!value || showEmpty" value="0">Select Service</option>
            <option
                v-for="service in data?.services.data"
                :key="service.id"
                :value="service.id"
                :selected="service.id === value"
            >
                {{ service.title }}
            </option>
        </template>
    </ControlsSelect>
</template>
