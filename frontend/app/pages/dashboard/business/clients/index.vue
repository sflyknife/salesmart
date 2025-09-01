<script setup lang="ts">
    import { mdiBriefcaseAccount, mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    import { useAdminClientsQuery } from '~~/graphql/queries/admin/clients.hook'
    import { useAdminClientDeleteMutation } from '~~/graphql/mutations/admin/client-delete.hook'
    import type { ClientFragment } from '~~/graphql/fragments/client-fragment.hook'

    const page = useRoutePaginator()
    const router = useRouter()
    const route = useRoute()
    const baseURL = route.path

    const {
        data,
        fetching,
        error,
        executeQuery: refetch,
    } = useAdminClientsQuery({
        variables: {
            page: page,
        },
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: deleteClient } = useAdminClientDeleteMutation()
    const { promptDelete } = useGraphQLPrompt()

    const onDelete = (client: ClientFragment) => {
        promptDelete(
            'Client',
            `${client.title} [${client.businessName}]`,
            async () => {
                const resp = await deleteClient({
                    id: client.id,
                })
                await refetch()
                return resp
            },
        )
    }

    const rowClass =
        'grid grid-cols-[1fr,1fr,2fr,1fr,1fr] gap-4 py-2 items-center'
    useDashboardMeta(
        { icon: String(mdiBriefcaseAccount) },
        true,
        '/dashboard/business/clients',
    )
</script>

<template>
    <div>
        <div class="flex">
            <div>Clients</div>
            <div class="grow"></div>
            <div>
                <ButtonsBase @click="router.push(`${baseURL}/new`)"
                    >New Client</ButtonsBase
                >
            </div>
        </div>
        <LayoutGrid
            :items="data?.adminClients?.data"
            :fetching="fetching"
            :row-class="rowClass"
            :empty-text="error ? 'Error fetching clients' : 'No clients found'"
            :total-pages="data?.adminClients?.paginatorInfo.lastPage ?? 0"
            :current-page="data?.adminClients?.paginatorInfo.currentPage ?? 1"
            :skeleton="{
                rows: 5,
                cols: 5,
                rowClass,
            }"
            @update:current-page="page = $event"
        >
            <template #header>
                <div>Title</div>
                <div>Business Name</div>
                <div>Email</div>
                <div>Phone</div>
            </template>
            <template #default="{ item }">
                <div>{{ item.title }}</div>
                <div>{{ item.businessName }}</div>
                <div>{{ item.email }}</div>
                <div>{{ item.phone }}</div>
                <div class="text-right">
                    <ButtonsIcon
                        size="sm"
                        :icon="mdiPencil"
                        class="mr-2"
                        @click="router.push(`${baseURL}/${item.id}`)"
                    />
                    <ButtonsIcon
                        size="sm"
                        :icon="mdiTrashCanOutline"
                        variant="error"
                        @click="onDelete(item)"
                    />
                </div>
            </template>
        </LayoutGrid>
    </div>
</template>
