<script setup lang="ts">
    import { useAdminRoleQuery } from '~~/graphql/queries/admin/role.hook'
    const props = defineProps<{
        role?: { id: number }
    }>()

    const { data, resume, pause } = useAdminRoleQuery({
        variables: {
            id: props.role?.id ?? 0,
        },
        pause: computed(() => !props.role),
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

    watch(
        () => props.role,
        (role) => {
            if (role) {
                resume()
            } else {
                pause()
            }
        },
    )

    const onSubmit = () => {}
</script>
<template>
    <OverlaysDialog :title="role ? 'Edit Role' : 'New Role'">
        <FormsRole
            id="role-form"
            class="mb-4"
            :role="currentRole"
            @submit="onSubmit"
        />
        <template #buttons="{ close }">
            <ButtonsBase @click="close">Cancel</ButtonsBase>
            <ButtonsBase type="submit" form="role-form" class="ml-2">
                {{ role ? 'Update' : 'Create' }}
            </ButtonsBase>
        </template>
    </OverlaysDialog>
</template>
