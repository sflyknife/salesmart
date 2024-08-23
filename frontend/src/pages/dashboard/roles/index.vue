<script setup lang="ts">
    import { mdiAccountGroup } from '@mdi/js'
    import { useAdminRolesQuery } from '~~/graphql/queries/admin/roles.hook'
    const currentPage = useRoutePaginator()
    const rows = 12
    const { data, fetching } = useAdminRolesQuery({
        variables: {
            first: rows,
            page: currentPage,
        },
    })

    const modelOpen = ref(false)
    const selectedRole = ref<{ id: number }>()

    const onEdit = (role: { id: number }) => {
        selectedRole.value = role
        modelOpen.value = true
    }

    const onClose = () => {
        modelOpen.value = false
        selectedRole.value = undefined
    }

    const rowClass =
        'grid-cols-[8rem,1fr,8rem,7rem] border-b-primary-500/50 py-2 gap-x-4 items-center'
</script>
<template>
    <div class="h-full flex flex-col">
        <AdminDashboardTitle :icon="mdiAccountGroup">Roles</AdminDashboardTitle>
        <LayoutGrid
            v-model:current-page="currentPage"
            :skeleton="{
                cols: 4,
                rows,
            }"
            :items="data?.adminRoles.data"
            :total-pages="data?.adminRoles.paginatorInfo.lastPage"
            :fetching="fetching"
            :row-class="rowClass"
        >
            <template #header>
                <div class="col-span-1">Title</div>
                <div>Description</div>
                <div>Type</div>
                <div></div>
            </template>
            <template #default="{ item }">
                <div>{{ item.title }}</div>
                <div>{{ item.description }}</div>
                <div>
                    {{ item.system ? 'System Built-in' : 'Custom' }}
                </div>
                <div class="text-right">
                    <ButtonsRowActions
                        size="sm"
                        rounded
                        :disabled="item.system ? ['Edit', 'Delete'] : []"
                        @edit="onEdit(item)"
                    />
                </div>
            </template>
        </LayoutGrid>
        <DialogsRoleEdit
            :model-value="modelOpen"
            :role="selectedRole"
            @update:model-value="onClose"
        />
    </div>
</template>
