<script setup lang="ts">
    import { useAdminRoleQuery } from '~~/graphql/queries/admin/role.hook'
    const route = useRoute()
    const id = computed(() => Number(route.params.id) || 0)

    const { data } = useAdminRoleQuery({
        variables: {
            id,
        },
        pause: computed(() => !id.value),
    })
    const currentRole = computed(() => {
        return data.value?.adminRole
            ? {
                  title: data.value.adminRole.title,
                  description: data.value.adminRole.description,
                  permissions: data.value.adminRole.permissions.reduce(
                      (acc, permission) => {
                          acc[permission.id] = true
                          return acc
                      },
                      {} as Record<number, boolean>,
                  ),
              }
            : null
    })

    const onSubmit = () => {}
</script>
<template>
    <div>
        <AdminDashboardTitle>
            {{ id ? 'Edit Role' : 'New Role' }}
        </AdminDashboardTitle>
        <FormsRole
            id="role-form"
            class="mb-4"
            :role="currentRole"
            @submit="onSubmit"
        />
        <ButtonsBase type="submit" form="role-form" class="ml-2">
            {{ id ? 'Update' : 'Create' }}
        </ButtonsBase>
    </div>
</template>
