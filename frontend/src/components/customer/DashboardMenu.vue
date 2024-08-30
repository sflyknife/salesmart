<script setup lang="ts">
    import {
        mdiCardAccountDetailsOutline,
        mdiCartArrowRight,
        mdiExitToApp,
        mdiShieldKeyOutline,
    } from '@mdi/js'

    const passwordModalOpen = ref(false)
    const userStore = useUserStore()
    const logout = () => {
        userStore.logout()
        navigateTo('/login')
    }
    useHead({
        title: 'My Dashboard',
    })
</script>
<template>
    <div
        class="pane-primary p-2 [&>*:not(:empty)]:p-2 [&>*]:rounded [&>*:has(svg):hover]:bg-primary-200/20 [&>*]:transition-colors [&>*]:cursor-pointer rounded-lg"
    >
        <NuxtLink class="font-medium text-lg block" to="/dashboard"
            >Dashboard</NuxtLink
        >
        <NuxtLink
            to="/dashboard/my-orders"
            class="relative block"
            active-class="text-bold"
        >
            <SvgIcon
                class="inline-block mr-2"
                :icon="mdiCartArrowRight"
            />Orders
            <div
                v-if="userStore.user?.pendingOrderCount"
                class="absolute right-4 top-2.5 w-6 h-6 bg-red-500/70 text-white rounded-full flex items-center justify-center"
            >
                {{ userStore.user?.pendingOrderCount }}
            </div>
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
