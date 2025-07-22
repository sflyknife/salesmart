<script setup lang="ts">
    import { watch } from 'vue'
    import type { RoleDataType } from '~/types/role'
    import { useAdminPermissionsQuery } from '~~/graphql/queries/admin/permissions.hook'
    const props = defineProps<{
        role?: RoleDataType | null
    }>()
    const first = 48 // Should be enough to cover all permissions

    const { data: permissionsData } = useAdminPermissionsQuery({
        variables: {
            first,
            page: 1,
        },
    })

    const emit = defineEmits<{
        submit: [RoleDataType]
    }>()

    const initialData: RoleDataType = {
        title: '',
        description: '',
        permissions: {},
    }

    const data = shallowRef<RoleDataType>(initialData)
    const permissionGroups = computed(() => {
        const groups: Record<
            string,
            { id: number; title: string; key: string }[]
        > = {}
        permissionsData.value?.adminPermissions.data.forEach((permission) => {
            const [groupName] = permission.key.split(':') as [string, string]
            const group = groups[groupName] ?? []
            group.push(permission)
            groups[groupName] = group
        })
        return Object.keys(groups).map((key) => ({
            title: key,
            permissions: groups[key],
        }))
    })
    const onSubmit = (e: Event) => {
        const form = e.target as HTMLFormElement
        if (!form.checkValidity()) {
            form.reportValidity()
            return
        }
        emit('submit', data.value)
    }

    watch(
        () => props.role,
        (role) => {
            if (role) {
                data.value = {
                    title: role.title,
                    description: role.description,
                    permissions: role.permissions,
                }
            } else {
                data.value = initialData
            }
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <form @submit.prevent="onSubmit">
        <div class="form-field gap-2">
            <label class="label-primary" for="title">Title*</label>
            <ControlsInput
                id="title"
                v-model="data.title"
                class="rounded"
                name="title"
                required
            />
            <label class="label-primary" for="description">Description</label>
            <ControlsTextarea
                id="description"
                v-model="data.description"
                class="rounded h-24"
                name="description"
                placeholder="Optional description"
            />
        </div>
        <h3 class="text-lg my-4 font-medium label-primary">Permissions:</h3>
        <fieldset
            v-for="group in permissionGroups"
            :key="group.title"
            class="border-2 rounded p-4 box-primary mb-2"
        >
            <legend class="capitalize px-2">{{ group.title }}</legend>
            <div class="grid grid-cols-5 text-sm gap-2">
                <label
                    v-for="permission in group.permissions"
                    :key="permission.id"
                >
                    <ControlsCheckbox
                        class="align-middle"
                        :name="permission.key"
                        :model-value="data.permissions[permission.id] ?? false"
                        :variant="
                            data.permissions[permission.id]
                                ? 'primary'
                                : 'secondary'
                        "
                        @update:model-value="
                            data = {
                                ...data,
                                permissions: {
                                    ...data.permissions,
                                    [permission.id]: $event ?? false,
                                },
                            }
                        "
                    />
                    {{ permission.title }}
                </label>
            </div>
        </fieldset>
    </form>
</template>
