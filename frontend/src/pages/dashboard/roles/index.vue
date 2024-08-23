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

    const onEdit = (role: { id: number; system: boolean }) => {
        if (role.system) {
            return
        }
        navigateTo(`/dashboard/roles/${role.id}`)
    }

    const rowClass =
        'grid-cols-[8rem,1fr,8rem,7rem] border-b-primary-500/50 py-2 gap-x-4 items-center'
</script>
<template>
    <div class="h-full flex flex-col">
        <AdminDashboardTitle
            :icon="mdiAccountGroup"
            title="Roles"
            class="flex justify-between items-center"
        >
            <ButtonsBase rounded @click="navigateTo('/dashboard/roles/0')"
                >New Role</ButtonsBase
            >
        </AdminDashboardTitle>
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
    </div>
</template>
