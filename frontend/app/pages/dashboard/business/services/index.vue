<script setup lang="ts">
    import { mdiAccountWrench, mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    import { useServicesQuery } from '~~/graphql/queries/services.hook'
    import { useAdminServiceDeleteMutation } from '~~/graphql/mutations/admin/service-delete.hook'
    import type { ServiceFragment } from '~~/graphql/fragments/service-fragment.hook'

    const page = useRoutePaginator()
    const router = useRouter()
    const route = useRoute()
    const baseURL = route.path

    const {
        data,
        fetching,
        error,
        executeQuery: refetch,
    } = useServicesQuery({
        variables: {
            page: page,
        },
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: deleteService } = useAdminServiceDeleteMutation()
    const { promptDelete } = useGraphQLPrompt()

    const onDelete = (service: ServiceFragment) => {
        promptDelete('Service', `${service.title}`, async () => {
            const resp = await deleteService({
                id: service.id,
            })
            await refetch()
            return resp
        })
    }

    const rowClass = 'grid grid-cols-[1fr,2fr,1fr,1fr] gap-4 py-2 items-center'
    useDashboardMeta(
        { icon: String(mdiAccountWrench) },
        true,
        '/dashboard/business/services',
    )
</script>

<template>
    <div>
        <div class="flex">
            <div>Services</div>
            <div class="grow"></div>
            <div>
                <ButtonsBase @click="router.push(`${baseURL}/new`)"
                    >New Service</ButtonsBase
                >
            </div>
        </div>
        <LayoutGrid
            :items="data?.services?.data"
            :fetching="fetching"
            :row-class="rowClass"
            :empty-text="
                error ? 'Error fetching services' : 'No services found'
            "
            :total-pages="data?.services?.paginatorInfo.lastPage ?? 0"
            :current-page="data?.services?.paginatorInfo.currentPage ?? 1"
            :skeleton="{
                rows: 5,
                cols: 4,
                rowClass,
            }"
            @update:current-page="page = $event"
        >
            <template #header>
                <div>Title</div>
                <div>Description</div>
                <div>Rate</div>
                <div>Actions</div>
            </template>
            <template #default="{ item }">
                <div>{{ item.title }}</div>
                <div>{{ item.description }}</div>
                <div>{{ item.rate }}</div>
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
