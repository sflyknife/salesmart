<script setup lang="ts">
    import { useAdminCustomersQuery } from '~~/graphql/queries/admin/customers.hook'
    import dayjs from 'dayjs'
    import {
        mdiClose,
        mdiEmoticonExcitedOutline,
        mdiLockAlert,
        mdiLockOpenCheckOutline,
        mdiShieldCheck,
    } from '@mdi/js'
    import type { CustomerSearchInput } from '~~/graphql/types'
    import { useAdminCustomerUpdateMutation } from '~~/graphql/mutations/admin/customer-update.hook'
    const searchString = ref('')
    const searchInput = shallowReactive<CustomerSearchInput>({})
    const router = useRouter()

    const currentPage = useRoutePaginator()
    const rows = 12

    const { data, fetching } = useAdminCustomersQuery({
        variables: {
            input: searchInput,
            page: currentPage,
            first: rows,
        },
        requestPolicy: 'cache-and-network',
    })
    const { executeMutation: updateCustomer } = useAdminCustomerUpdateMutation()

    const doSearch = () => {
        searchInput.search = searchString.value
    }
    const { onLockClick } = useUserLock(updateCustomer)

    const rowClass =
        'grid-cols-[8rem,1fr,3fr,7rem,7rem,2fr,7rem] gap-4 border-b-primary-500/50 py-2 items-center'
</script>
<template>
    <div class="h-full flex flex-col">
        <form class="flex" @submit.prevent="doSearch">
            <ControlsInput
                v-model="searchString"
                name="Search"
                placeholder="Search by name or email"
                class="rounded-l-lg"
                @keyup.enter="doSearch"
            />
            <button type="submit" class="button-primary px-4 py-2 rounded-r-lg">
                Search
            </button>
            <div class="flex-grow"></div>
            <ButtonsBase @click="router.push('/dashboard/customers/0')">
                New Customer
            </ButtonsBase>
        </form>
        <ClientOnly>
            <div class="flex flex-col flex-grow pt-4 text-sm">
                <LayoutGrid
                    v-model:current-page="currentPage"
                    :skeleton="{ cols: 7, rows, rowClass: 'h-28' }"
                    :row-class="rowClass"
                    :total-pages="data?.customers.paginatorInfo.lastPage"
                    :fetching="fetching"
                    :items="data?.customers.data"
                    emtpy-text="No customers available."
                >
                    <template #header>
                        <div></div>
                        <div>Name</div>
                        <div>Email</div>
                        <div>Phone</div>
                        <div>Email verified</div>
                        <div>Reg Date</div>
                        <div>&nbsp;</div>
                    </template>
                    <template #default="{ item }">
                        <div>
                            <UploadedImage
                                class="aspect-square rounded pane-secondary flex items-center h-[8rem]"
                                :src="item.profile?.image?.path"
                                rounded
                            >
                                <template #placeholder>
                                    <SvgIcon
                                        :icon="mdiEmoticonExcitedOutline"
                                        size="fit"
                                        class="mx-auto text-4xl opacity-70"
                                    />
                                </template>
                            </UploadedImage>
                        </div>
                        <div>{{ item.firstName }} {{ item.lastName }}</div>
                        <div>{{ item.email }}</div>
                        <div>{{ item.profile.phone }}</div>
                        <div>
                            <SvgIcon
                                :icon="
                                    item.emailVerifiedAt
                                        ? mdiShieldCheck
                                        : mdiClose
                                "
                                :class="
                                    item.emailVerifiedAt
                                        ? 'label-primary'
                                        : 'label-error'
                                "
                            />
                        </div>
                        <div>
                            {{
                                dayjs(item.createdAt)
                                    .format('L LT')
                                    .toLowerCase()
                            }}
                        </div>
                        <div class="justify-end flex items-center">
                            <ButtonsRowActions
                                size="sm"
                                rounded
                                :hidden="['Delete']"
                                title="Edit"
                                @edit="
                                    router.push(
                                        `/dashboard/customers/${item.id}`,
                                    )
                                "
                            >
                                <ButtonsIcon
                                    title="Lock/Unlock"
                                    :rounded="false"
                                    size="sm"
                                    :icon="
                                        item.disabled
                                            ? mdiLockAlert
                                            : mdiLockOpenCheckOutline
                                    "
                                    :variant="
                                        item.disabled ? 'warning' : 'primary'
                                    "
                                    class="rounded-r"
                                    @click="onLockClick(item)"
                                />
                            </ButtonsRowActions>
                        </div>
                    </template>
                </LayoutGrid>
            </div>
        </ClientOnly>
    </div>
</template>
