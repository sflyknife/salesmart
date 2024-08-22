<script setup lang="ts">
    import {
        mdiEmoticonExcitedOutline,
        mdiLockAlert,
        mdiLockOpenCheckOutline,
    } from '@mdi/js'
    import dayjs from 'dayjs'
    import { useAdminStaffUpdateMutation } from '~~/graphql/mutations/admin/staff-update.hook'
    import { useAdminStaffsQuery } from '~~/graphql/queries/admin/staffs.hook'
    import type { UserSearchInput } from '~~/graphql/types'

    const currentPage = useRoutePaginator()
    const rows = 12

    // const messageStore = useMessageStore()
    // const confirmationStore = useConfirmationStore()

    const searchInput = shallowReactive<UserSearchInput>({})
    const searchString = ref('')

    const { data, fetching } = useAdminStaffsQuery({
        variables: {
            first: rows,
            page: currentPage,
            input: searchInput,
        },
        requestPolicy: 'cache-and-network',
    })

    const doSearch = () => {
        searchInput.search = searchString.value
    }
    const { executeMutation: updateStaff } = useAdminStaffUpdateMutation()

    const { onLockClick } = useUserLock(updateStaff)
    const rowClass =
        'grid-cols-[8rem,7rem,1fr,3fr,7rem,6rem,5rem] gap-4 border-b-primary-500/50 py-2 items-center'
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
            <ButtonsBase @click="navigateTo('/dashboard/staffs/0')">
                New Staff
            </ButtonsBase>
        </form>
        <ClientOnly>
            <div class="flex flex-col flex-grow pt-4 text-sm">
                <LayoutGrid
                    v-model:current-page="currentPage"
                    :skeleton="{ cols: 7, rows, rowClass: 'h-28' }"
                    :row-class="rowClass"
                    :total-pages="data?.adminStaffs.paginatorInfo.lastPage"
                    :fetching="fetching"
                    :items="data?.adminStaffs.data"
                    emtpy-text="No Staff available."
                >
                    <template #header>
                        <div></div>
                        <div>Name</div>
                        <div>Phone</div>
                        <div>Email</div>
                        <div>Role</div>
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
                        <div>{{ item.profile.phone }}</div>
                        <div>{{ item.email }}</div>
                        <div>{{ item.role.title }}</div>
                        <div class="whitespace-pre-line">
                            {{
                                dayjs(item.createdAt)
                                    .format('L\nLT')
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
                                    navigateTo(`/dashboard/staffs/${item.id}`)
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
