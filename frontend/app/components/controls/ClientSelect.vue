<script setup lang="ts">
    import { useAdminClientsQuery } from '~~/graphql/queries/admin/clients.hook'
    defineProps<{
        showEmpty?: boolean
    }>()

    const { data, fetching } = useAdminClientsQuery({
        variables: {
            page: 1,
            first: 50,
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
            <option v-if="!value || showEmpty" value="0">Select Client</option>
            <option
                v-for="client in data?.adminClients.data"
                :key="client.id"
                :value="client.id"
                :selected="client.id === value"
            >
                {{ client.title }}
            </option>
        </template>
    </ControlsSelect>
</template>
