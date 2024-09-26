<script setup lang="ts">
    import { mdiInvoiceListOutline } from '@mdi/js'
    import dayjs from 'dayjs'
    import { useAdminTransactionsQuery } from '~~/graphql/mutations/admin/transactions.hook'
    const searchString = ref('')
    const page = useRoutePaginator()
    const first = 12
    const searchInput = reactive({
        search: '',
    })

    const { data, fetching } = useAdminTransactionsQuery({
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
        'grid-cols-[8rem,10rem,10rem,10rem,1fr,6rem] gap-4 items-center box-primary py-2'
</script>
<template>
    <div>
        <AdminDashboardTitle :icon="mdiInvoiceListOutline"
            >Transactions</AdminDashboardTitle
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
            :items="data?.adminTransactions?.data"
            :fetching="fetching"
            :row-class="rowClass"
            :total-pages="data?.adminTransactions?.paginatorInfo.lastPage"
            :skeleton="{
                cols: 6,
                rows: 5,
                rowClass: 'h-16',
            }"
            header-class="mb-2 pb-2 font-medium"
        >
            <template #header>
                <div>Date</div>
                <div>Type</div>
                <div>Gateway</div>
                <div>Status</div>
                <div>Order Number</div>
                <div class="text-right">Amount</div>
            </template>
            <template #default="{ item }">
                <div>{{ dayjs(item.createdAt).format('YYYY-MM-DD') }}</div>
                <div
                    :class="{
                        capitalize: true,
                        'text-green-500': item.type === 'charge',
                        'text-red-500': item.type === 'refund',
                    }"
                >
                    {{ item.type }}
                </div>
                <div>{{ item.paymentGateway }}</div>
                <div class="capitalize">{{ item.status }}</div>
                <div>
                    <a
                        class="link-primary"
                        :href="`/dashboard/orders/${item.transactable.orderNumber}`"
                        target="_blank"
                    >
                        {{ item.transactable.orderNumber }}
                    </a>
                </div>
                <div
                    class="text-right"
                    :class="{
                        'text-green-500': item.type === 'charge',
                        'text-red-500': item.type === 'refund',
                    }"
                >
                    {{ item.type === 'refund' ? '-' : '' }}
                    <LabelsMoney :value="item.amount" />
                </div>
            </template>
        </LayoutGrid>
    </div>
</template>
