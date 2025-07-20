<script setup lang="ts">
    import type { RoleDataType } from '~/types/role'
    import { useAdminRoleSaveMutation } from '~~/graphql/mutations/admin/role-save.hook'
    import { useAdminRoleQuery } from '~~/graphql/queries/admin/role.hook'
    import type { RoleSaveInput } from '~~/graphql/types'
    const route = useRoute()
    const id = computed(() => Number(route.params.id) || 0)

    const { data, fetching, resume } = useAdminRoleQuery({
        variables: {
            id,
        },
        pause: computed(() => !id.value),
    })
    const messageStore = useMessageStore()

    const { executeMutation: saveRole, fetching: saving } =
        useAdminRoleSaveMutation()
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

    const onSubmit = async (formData: RoleDataType) => {
        if (fetching.value) {
            return
        }
        const id = Number(route.params.id)
        const input: RoleSaveInput = {
            title: formData.title,
            description: formData.description,
            permissions: Object.keys(formData.permissions)
                .filter((k) => formData.permissions[Number(k)])
                .map((key) => Number(key)),
        }
        const resp = await saveRole(
            id
                ? {
                      id,
                      input,
                  }
                : {
                      input,
                  },
        )
        messageStore.fireGraphQLResult(
            resp,
            id ? 'Role updated' : 'Role created',
        )
        if (resp.data?.adminRoleSave?.id) {
            navigateTo({
                path: '/dashboard/roles/' + resp.data.adminRoleSave.id,
                replace: true,
            })
            resume()
        }
    }
    watch(data, (roleData) => {
        if (roleData?.adminRole?.system) {
            messageStore.fireToastMessage({
                type: 'error',
                message: 'System roles cannot be edited',
            })
            navigateTo('/dashboard/roles')
        }
    })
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
        <div class="text-right">
            <ButtonsBase
                type="submit"
                form="role-form"
                class="ml-2"
                :loading="saving"
            >
                {{ id ? 'Update' : 'Create' }}
            </ButtonsBase>
        </div>
    </div>
</template>
