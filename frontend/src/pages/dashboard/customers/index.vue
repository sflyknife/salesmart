<script setup lang="ts">
    import { useAdminCustomersQuery } from '~~/graphql/queries/admin/customers.hook'
    import dayjs from 'dayjs'
    import { mdiLockAlert, mdiLockOpenCheckOutline } from '@mdi/js'
    import type { CustomerSearchInput } from '~~/graphql/types'
    import { useAdminCustomerUpdateMutation } from '~~/graphql/mutations/admin/customer-update.hook'
    import type { UserFragment } from '~~/graphql/fragments/user-fragment.hook'
    const searchString = ref('')
    const searchInput = shallowReactive<CustomerSearchInput>({})
    const router = useRouter()

    const currentPage = useRoutePaginator()
    const messageStore = useMessageStore()
    const confirmationStore = useConfirmationStore()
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

    const onLockClick = (user: UserFragment) => {
        const message = user.disabled
            ? 'Are you sure you want to unlock this user?'
            : 'Are you sure you want to lock this user?'
        confirmationStore.openConfirmation({
            title: 'Please Confirm',
            content: message,
            actionText: user.disabled ? 'Unlock' : 'Lock',
            variant: user.disabled ? 'primary' : 'warning',
            callback: async (close) => {
                confirmationStore.busy = true
                const result = await updateCustomer({
                    id: user.id,
                    input: {
                        disabled: !user.disabled,
                    },
                }).finally(() => {
                    confirmationStore.busy = false
                })
                if (result.data?.adminCustomerUpdate) {
                    messageStore.fireToastMessage({
                        message:
                            'User ' + (user.disabled ? 'unlocked' : 'locked'),
                        type: 'success',
                    })
                    close()
                } else {
                    const error = getErrorMessage(result)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to update user',
                        type: 'error',
                    })
                }
            },
        })
    }

    const rowClass =
        'grid-cols-[8rem,1fr,3fr,auto,7rem] gap-4 border-b-primary-500/50 py-2 items-center'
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
            <ButtonsBase> New Customer </ButtonsBase>
        </form>
        <ClientOnly>
            <div class="flex flex-col flex-grow pt-4 text-sm">
                <LayoutGrid
                    v-model:current-page="currentPage"
                    :skeleton="{ cols: 5, rows, rowClass: 'h-28' }"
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
                        <div>Reg Date</div>
                        <div>&nbsp;</div>
                    </template>
                    <template #default="{ item }">
                        <div>
                            <UploadedImage
                                class="image-grid"
                                :src="item.profile?.image?.path"
                            />
                        </div>
                        <div>{{ item.firstName }} {{ item.lastName }}</div>
                        <div>{{ item.email }}</div>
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
                                @edit="
                                    router.push(
                                        `/dashboard/customers/${item.id}`,
                                    )
                                "
                            >
                                <ButtonsIcon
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
