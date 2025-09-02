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
        mdiBriefcaseAccount,
        mdiTagText,
        mdiPrinterPosWrenchOutline,
        mdiClockOutline,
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

    const menuClass =
        'block relative dark:hover:bg-primary-700/20 grow rounded p-2 transition-colors'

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
            children: [
                {
                    label: 'Timesheets',
                    to: '/dashboard/business/timesheets',
                    icon: mdiClockOutline,
                },
                {
                    label: 'Clients',
                    to: '/dashboard/business/clients',
                    icon: mdiBriefcaseAccount,
                },
                {
                    label: 'Services',
                    to: '/dashboard/business/services',
                    icon: mdiPrinterPosWrenchOutline,
                },
                {
                    label: 'Tax Code',
                    to: '/dashboard/business/tax-code',
                    icon: mdiTagText,
                },
            ],
        },
    ]
</script>

<template>
    <div
        class="pane-primary p-2 [&>*]:rounded [&>*]:transition-colors [&>*]:cursor-pointer rounded-lg"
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
            <template
                v-if="typeof menu !== 'string' && (!menu.adminOnly || isAdmin)"
            >
                <UiControlsAccordion
                    v-if="'children' in menu"
                    :model-value="true"
                    :label="menu.label"
                    class="p-0"
                >
                    <template #label>
                        <NuxtLink
                            :to="menu.to"
                            :class="menuClass"
                            active-class="font-bold"
                        >
                            <SvgIcon
                                class="inline-block mr-2 rounded"
                                :icon="menu.icon"
                            />
                            {{ menu.label }}
                        </NuxtLink>
                    </template>
                    <div>
                        <NuxtLink
                            v-for="child in menu.children"
                            :key="child.to"
                            :to="child.to"
                            :class="menuClass"
                            class="pl-6"
                            active-class="font-bold"
                        >
                            <SvgIcon
                                class="inline-block mr-2"
                                :icon="child.icon"
                            />
                            {{ child.label }}
                        </NuxtLink>
                    </div>
                </UiControlsAccordion>
                <NuxtLink
                    v-else
                    :to="menu.to"
                    :class="menuClass"
                    active-class="font-bold"
                >
                    <SvgIcon class="inline-block mr-2" :icon="menu.icon" />
                    {{ menu.label }}
                </NuxtLink>
            </template>
        </template>
        <div
            class="border-b m-2 border-b-primary-200 dark:border-b-primary-600"
        ></div>
        <NuxtLink
            to="/dashboard/profile"
            :class="menuClass"
            active-class="font-bold bg-primary-300/20"
        >
            <SvgIcon
                class="inline-block mr-2"
                :icon="mdiCardAccountDetailsOutline"
            />
            My Profile
        </NuxtLink>
        <div :class="menuClass" @click="passwordModalOpen = true">
            <SvgIcon class="inline-block mr-2" :icon="mdiShieldKeyOutline" /> My
            Password
        </div>
        <div :class="menuClass" @click="logout">
            <SvgIcon class="inline-block mr-2" :icon="mdiExitToApp" />Log out
        </div>
        <Teleport to="#teleports">
            <DialogsPasswordUpdate v-model="passwordModalOpen" />
        </Teleport>
    </div>
</template>
