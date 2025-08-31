<script setup lang="ts">
    import {
        mdiAccountGroup,
        mdiAccountTieHat,
        mdiBankOutline,
        mdiCartArrowRight,
        mdiCubeOutline,
        mdiFileTableBoxMultiple,
        mdiShieldAccount,
        mdiTruckCargoContainer,
        mdiWarehouse,
        mdiCardAccountDetailsOutline,
        mdiShieldKeyOutline,
        mdiExitToApp,
        mdiFileDocumentOutline,
        mdiBagSuitcaseOutline,
    } from '@mdi/js'
    import { useAdminOrdersPendingCountQuery } from '~~/graphql/queries/admin/orders-pending-count.hook'

    const userStore = useUserStore()
    const isAdmin = computed(() => userStore.user?.role?.key === 'admin')
    const passwordModalOpen = ref(false)
    const { data: pendingOrderData } = useAdminOrdersPendingCountQuery({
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

    const menus = [
        {
            label: 'Customers',
            icon: mdiAccountGroup,
            to: '/dashboard/customers',
        },
        {
            label: 'Staff',
            icon: mdiAccountTieHat,
            to: '/dashboard/staffs',
            adminOnly: true,
        },
        {
            label: 'Roles and Permissions',
            icon: mdiShieldAccount,
            to: '/dashboard/roles',
            adminOnly: true,
        },
        {
            label: 'Categories',
            icon: mdiFileTableBoxMultiple,
            to: '/dashboard/categories',
        },
        {
            label: 'Products',
            icon: mdiCubeOutline,
            to: '/dashboard/products',
        },
        {
            label: 'Warehouses',
            icon: mdiWarehouse,
            to: '/dashboard/warehouses',
        },
        {
            label: 'Shipping',
            icon: mdiTruckCargoContainer,
            to: '/dashboard/shipping',
        },
        '-',
        {
            label: 'Orders',
            icon: mdiCartArrowRight,
            to: '/dashboard/orders',
            pendingCount: pendingOrderData?.value?.adminOrdersPendingCount,
        },
        {
            label: 'Transactions',
            icon: mdiBankOutline,
            to: '/dashboard/transactions',
        },
        {
            label: 'Reports',
            icon: mdiFileDocumentOutline,
            to: '/dashboard/reports',
        },
        '-',
        {
            label: 'Business',
            icon: mdiBagSuitcaseOutline,
            to: '/dashboard/business',
        },
    ]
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
        <template
            v-for="(menu, i) in menus"
            :key="typeof menu === 'string' ? `divider-${i}` : menu.to"
        >
            <div
                v-if="typeof menu === 'string'"
                class="border-b m-2 border-b-primary-200 dark:border-b-primary-600"
            ></div>
            <NuxtLink
                v-if="typeof menu !== 'string' && (!menu.adminOnly || isAdmin)"
                :to="menu.to"
                class="block relative"
                active-class="font-bold"
            >
                <SvgIcon class="inline-block mr-2" :icon="menu.icon" />
                {{ menu.label }}
            </NuxtLink>
        </template>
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
