<script setup lang="ts">
    import { useAdminRolesQuery } from '~~/graphql/queries/admin/roles.hook'
    const props = defineProps<{
        staffOnly?: boolean
    }>()
    const { data, fetching } = useAdminRolesQuery({
        variables: {
            first: 20,
            page: 1,
        },
        requestPolicy: 'cache-and-network',
    })
    const value = defineModel<number>()
    const onChange = (e: Event) => {
        const target = e.target as HTMLSelectElement
        if (target.value) {
            value.value = Number(target.value)
        }
    }
    const options = computed(() => {
        return data.value?.adminRoles?.data.filter((role) =>
            props.staffOnly ? !['customer'].includes(role.key) : true,
        )
    })
    value.value = options.value?.[0]?.id ?? 0
</script>
<template>
    <ControlsSelect :model-value="String(value)" @change="onChange">
        <option v-if="fetching" disabled>Loading...</option>
        <template v-else>
            <option
                v-for="role in options"
                :key="role.id"
                :value="role.id"
                :selected="String(role.id) === String(value)"
            >
                {{ role.title }}
            </option>
        </template>
    </ControlsSelect>
</template>
