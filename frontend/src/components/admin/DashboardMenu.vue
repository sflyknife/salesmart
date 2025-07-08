<script setup lang="ts">
    import {
        mdiAccountGroup,
        mdiAccountTieHat,
        mdiBankOutline,
        mdiCardAccountDetailsOutline,
        mdiCartArrowRight,
        mdiCubeOutline,
        mdiExitToApp,
        mdiFileTableBoxMultiple,
        mdiInvoiceListOutline,
        mdiShieldAccount,
        mdiShieldKeyOutline,
        mdiTruckCargoContainer,
        mdiWarehouse,
    } from '@mdi/js'
    import { useAdminOrdersPendingCountQuery } from '~~/graphql/queries/admin/orders-pending-count.hook'

    const userStore = useUserStore()
    const isAdmin = computed(() => userStore.user?.role?.key === 'admin')
    const passwordModalOpen = ref(false)
    const {
        data: pendingOrderData,
        error: pendingOrderError,
        fetching: pendingOrderFetching,
    } = useAdminOrdersPendingCountQuery({
        variables: {},
        requestPolicy: 'cache-and-network',
    })
    const logout = () => {
        userStore.logout()
        navigateTo('/login')
    }
    useHead({
        title: 'Dashboard - Admin portal',
    })
</script>

<template>
    <div
        class="pane-primary p-2 [&>*:not(:empty)]:p-2 [&>*]:rounded [&>*:has(svg):hover]:bg-primary-200/20 [&>*]:transition-colors [&>*]:cursor-pointer rounded-lg"
    >
        <NuxtLink class="font-medium text-lg block" to="/dashboard"
            >Dashboard</NuxtLink
        >
        <div
            class="border-b m-2 border-b-primary-200 dark:border-b-primary-600"
        ></div>
        <NuxtLink
            to="/dashboard/customers"
            class="block relative"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiAccountGroup" />
            Customer
        </NuxtLink>
        <NuxtLink
            v-if="isAdmin"
            to="/dashboard/staffs"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiAccountTieHat" /> Staff
        </NuxtLink>
        <NuxtLink
            v-if="isAdmin"
            to="/dashboard/roles"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiShieldAccount" />
            Roles and Permissions
        </NuxtLink>
        <NuxtLink
            to="/dashboard/categories"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon
                class="inline-block mr-2"
                :icon="mdiFileTableBoxMultiple"
            />
            Categories
        </NuxtLink>
        <NuxtLink
            to="/dashboard/products"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiCubeOutline" />
            Products
        </NuxtLink>
        <NuxtLink
            to="/dashboard/warehouses"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiWarehouse" />
            Warehouses
        </NuxtLink>
        <NuxtLink
            to="/dashboard/shipping"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiTruckCargoContainer" />
            Shipping
        </NuxtLink>
        <div
            class="border-b m-2 border-b-primary-200 dark:border-b-primary-600"
        ></div>
        <NuxtLink
            v-if="!pendingOrderError && !pendingOrderFetching"
            to="/dashboard/orders"
            class="relative block"
            active-class="font-bold"
        >
            <SvgIcon
                class="inline-block mr-2"
                :icon="mdiCartArrowRight"
            />Orders
            <div
                v-if="pendingOrderData?.adminOrdersPendingCount"
                class="absolute right-4 top-2 w-6 h-6 bg-red-500/70 text-white rounded-full flex items-center justify-center"
            >
                {{ pendingOrderData.adminOrdersPendingCount }}
            </div>
        </NuxtLink>
        <NuxtLink
            to="/dashboard/transactions"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiBankOutline" />
            Transactions
        </NuxtLink>
        <NuxtLink
            to="/dashboard/invoices"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon class="inline-block mr-2" :icon="mdiInvoiceListOutline" />
            Invoices
        </NuxtLink>
        <NuxtLink
            to="/dashboard/reports"
            class="block"
            active-class="font-bold"
        >
            <SvgIcon
                class="inline-block mr-2"
                :icon="mdiFileTableBoxMultiple"
            />
            Reports
        </NuxtLink>
        <div
            class="border-b m-2 border-b-primary-200 dark:border-b-primary-600"
        ></div>
        <NuxtLink
            to="/dashboard/profile"
            class="block"
            active-class="font-bold bg-primary-300/20"
        >
            <SvgIcon
                class="inline-block mr-2"
                :icon="mdiCardAccountDetailsOutline"
            />
            My Profile
        </NuxtLink>
        <div @click="passwordModalOpen = true">
            <SvgIcon class="inline-block mr-2" :icon="mdiShieldKeyOutline" /> My
            Password
        </div>
        <div @click="logout">
            <SvgIcon class="inline-block mr-2" :icon="mdiExitToApp" />Log out
        </div>
        <Teleport to="#teleports">
            <DialogsPasswordUpdate v-model="passwordModalOpen" />
        </Teleport>
    </div>
</template>
