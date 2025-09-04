<script setup lang="ts">
    import { mdiAccountWrench, mdiNoteSearch, mdiPlus } from '@mdi/js'
    import {
        useServicesQuery,
        type ServicesQueryVariables,
    } from '~~/graphql/queries/services.hook'
    import { useAdminServiceDeleteMutation } from '~~/graphql/mutations/admin/service-delete.hook'
    import type { ServiceFragment } from '~~/graphql/fragments/service-fragment.hook'
    import { useTaxCodesQuery } from '~~/graphql/queries/tax-codes.hook'

    const page = useRoutePaginator()
    const router = useRouter()
    const route = useRoute()
    const baseURL = route.path

    const queryVariables = ref<ServicesQueryVariables>({
        page: page.value,
    })

    const {
        data,
        fetching,
        error,
        executeQuery: refetch,
    } = useServicesQuery({
        variables: queryVariables,
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: deleteService } = useAdminServiceDeleteMutation()
    const { data: taxData } = useTaxCodesQuery()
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

    const rowClass =
        'grid grid-cols-[2fr,2fr,1fr,1fr,2fr,1fr] gap-4 py-2 items-center'

    const mappedData = computed(() => {
        return data.value?.services.data.map((service) => {
            const taxCode = taxData.value?.taxCodes.data.find(
                (tc) => tc.id === service.taxCodeId,
            )
            const amountTax = taxCode?.percentage
                ? service.taxInclusive
                    ? service.rate -
                      Math.ceil(
                          service.rate / ((100 + taxCode.percentage) / 100),
                      ) // Tax should use ceiling
                    : (service.rate * taxCode.percentage) / 100
                : 0
            const totalAmount = !amountTax
                ? service.rate
                : service.taxInclusive
                  ? service.rate
                  : service.rate + amountTax

            return {
                ...service,
                taxCode,
                totalAmount: totalAmount && Math.round(totalAmount),
                taxAmount: amountTax && amountTax,
            }
        })
    })
    const onSearchSubmit = (event: Event) => {
        const form = event.target as HTMLFormElement
        const formData = new FormData(form)
        const searchString = formData.get('search-string') as string | null
        queryVariables.value = {
            page: page.value,
            title: searchString ? `%${searchString.trim()}%` : undefined,
        }
    }

    useDashboardMeta(
        { icon: String(mdiAccountWrench) },
        true,
        '/dashboard/business/services',
    )
</script>

<template>
    <div>
        <UiDelayedTeleport to="#dashboard-title-append">
            <ButtonsBase class="block" @click="router.push(`${baseURL}/new`)">
                <SvgIcon :icon="mdiPlus" class="inline-block" />
                New Service</ButtonsBase
            >
        </UiDelayedTeleport>
        <form
            id="service-search"
            class="flex justify-between items-center pane-primary rounded box-primary border"
            @submit.prevent="onSearchSubmit"
        >
            <div class="px-2">Search</div>
            <ControlsInput
                name="search-string"
                class="grow"
                clearable
                borderless
            />
            <ButtonsIcon
                :icon="mdiNoteSearch"
                type="submit"
                :rounded="false"
                class="rounded-r"
            />
        </form>
        <LayoutGrid
            :items="mappedData"
            :fetching="fetching"
            :row-class="rowClass"
            :empty-text="
                error ? 'Error fetching services' : 'No services found'
            "
            :total-pages="data?.services?.paginatorInfo.lastPage ?? 0"
            :current-page="data?.services?.paginatorInfo.currentPage ?? 1"
            :skeleton="{
                rows: 5,
                cols: 6,
                rowClass,
            }"
            @update:current-page="page = $event"
        >
            <template #header>
                <div>Title</div>
                <div>Description</div>
                <div class="text-right">Rate</div>
                <div class="text-right">Tax</div>
                <div class="text-right">Total</div>
                <div>&nbsp;</div>
            </template>
            <template #default="{ item }">
                <div>{{ item.title }}</div>
                <div>{{ item.description }}</div>
                <div class="text-right">
                    <LabelsMoney :value="item.rate" />/{{ item.unit }}
                </div>
                <div class="text-right">
                    {{
                        item.taxCode
                            ? `${item.taxCode.percentage}% ${item.taxInclusive ? 'incl.' : 'excl.'}`
                            : ''
                    }}
                </div>
                <div class="text-right">
                    <template v-if="item.totalAmount && item.taxAmount">
                        <LabelsMoney :value="item.totalAmount" />
                        (<LabelsMoney :value="item.taxAmount" />
                        {{ item.taxCode?.title }})
                    </template>
                </div>
                <div class="flex items-center justify-end">
                    <ButtonsRowActions
                        size="sm"
                        rounded
                        title="Edit"
                        @edit="router.push(`${baseURL}/${item.id}`)"
                        @delete="onDelete(item)"
                    />
                </div>
            </template>
        </LayoutGrid>
    </div>
</template>
