<script setup lang="ts">
    import { mdiInvoiceListOutline } from '@mdi/js'
    import dayjs from 'dayjs'
    import { useAdminInvoicesQuery } from '~~/graphql/mutations/admin/invoices.hook'
    const searchString = ref('')
    const page = useRoutePaginator()
    const first = 12
    const searchInput = reactive({
        search: '',
    })

    const { data, fetching } = useAdminInvoicesQuery({
        variables: {
            input: searchInput,
            first,
            page: page,
        },
        requestPolicy: 'cache-and-network',
    })
    const doSearch = () => {
        searchInput.search = searchString.value
    }
    const rowClass =
        'grid-cols-[8rem,10rem,1fr,10rem,6rem] gap-4 items-center box-primary py-2'
</script>
<template>
    <div>
        <AdminDashboardTitle :icon="mdiInvoiceListOutline"
            >Invoices</AdminDashboardTitle
        >
        <form class="flex mb-4" @submit.prevent>
            <ControlsInput
                v-model="searchString"
                name="Search"
                placeholder="Search"
                class="rounded-l-lg"
                @keydown.enter="doSearch"
            />
            <button
                class="button-primary px-4 y-2 rounded-r-lg"
                @click="doSearch"
            >
                Search
            </button>
            <div class="flex-grow"></div>
        </form>
        <LayoutGrid
            v-model:current-page="page"
            :items="data?.adminInvoices?.data"
            :fetching="fetching"
            :row-class="rowClass"
            :total-pages="data?.adminInvoices?.paginatorInfo.lastPage"
            :skeleton="{
                cols: 5,
                rows: 5,
                rowClass: 'h-20',
            }"
            header-class="mb-2 pb-2 font-medium"
        >
            <template #header>
                <div>Invoice Number</div>
                <div>Date Time</div>
                <div>Customer</div>
                <div>Paid Date</div>
                <div class="text-right">Total</div>
            </template>
            <template #default="{ item }">
                <div>{{ item.number }}</div>
                <div>
                    {{ dayjs(item.createdAt).format('ll') }}
                </div>
                <div>
                    {{ item.customer.firstName }} {{ item.customer.lastName }}
                    <br />
                    {{ item.customer.email }}
                </div>
                <div>
                    {{ item.paidAt ? dayjs(item.paidAt).format('ll') : '-' }}
                </div>
                <div class="text-right">
                    <LabelsMoney :value="item.amount" />
                </div>
            </template>
        </LayoutGrid>
    </div>
</template>
