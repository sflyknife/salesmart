<script setup lang="ts">
    import { mdiPencil, mdiTrashCanOutline } from '@mdi/js'
    import { useAdminCustomersQuery } from '~~/graphql/queries/admin/admin-customers.hook'
    import dayjs from 'dayjs'
    const searchString = ref('')
    const { data, executeQuery } = useAdminCustomersQuery({})

    const onSearchClick = () => {
        executeQuery({ searchString: searchString.value })
    }
</script>
<template>
    <div class="h-full flex flex-col">
        <form class="flex" @submit.prevent>
            <FormsInput
                v-model="searchString"
                name="Search"
                placeholder="Search"
                class="rounded-l-lg"
            />
            <button
                class="button-primary px-4 py-2 rounded-r-lg"
                @click="onSearchClick"
            >
                Search
            </button>
            <div class="flex-grow"></div>
            <ButtonsBaseButton> New Customer </ButtonsBaseButton>
        </form>
        <ClientOnly>
            <div class="flex flex-col flex-grow pt-4 text-sm">
                <div
                    class="grid grid-cols-[8rem,1fr,3fr,auto,auto] gap-4 border-b-primary-500/50 border-b-2 py-2 text-base"
                >
                    <div></div>
                    <div>Name</div>
                    <div>Email</div>
                    <div>Reg Date</div>
                    <div></div>
                </div>
                <div
                    v-for="customer in data?.customers.data"
                    :key="customer.id"
                    class="grid grid-cols-[8rem,1fr,3fr,auto,auto] gap-4 border-b-primary-500/50 border-b py-2 items-center"
                >
                    <div class="text-secondary-500">
                        <UploadedImage
                            class="block w-full aspect-[4/3] object-contain bg-secondary-100 mix-blend-multiply rounded"
                            :src="customer.profile?.image?.path"
                        />
                    </div>
                    <div>{{ customer.firstName }} {{ customer.lastName }}</div>
                    <div>{{ customer.email }}</div>
                    <div>
                        {{
                            dayjs(customer.createdAt)
                                .format('L LT')
                                .toLowerCase()
                        }}
                    </div>
                    <div class="text-right">
                        <ButtonsIconButton
                            size="sm"
                            :icon="mdiPencil"
                            :rounded="false"
                            class="rounded-l mr-[1px]"
                        />
                        <ButtonsIconButton
                            size="sm"
                            variant="error"
                            :icon="mdiTrashCanOutline"
                            :rounded="false"
                            class="rounded-r"
                        />
                    </div>
                </div>
                <div
                    v-if="!data?.customers.data.length"
                    class="text-center mb-2 py-4"
                >
                    No customers found.
                </div>
                <div class="flex-grow min-h-8"></div>
                <div class="flex justify-center w-fu">
                    <div class="w-8 h-8 pt-1 text-center pane-primary rounded">
                        1
                    </div>
                </div>
            </div>
        </ClientOnly>
    </div>
</template>
