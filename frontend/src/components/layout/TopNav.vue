<script setup lang="ts">
    import {
        mdiAccount,
        mdiAccountBadge,
        mdiCreation,
        mdiLogout,
        mdiMagnify,
        mdiThemeLightDark,
        mdiViewDashboard,
        mdiWeatherNight,
        mdiWeatherSunny,
    } from '@mdi/js'
    import SvgIcon from '../SvgIcon.vue'
    const themeStore = useThemeStore()
    const userStore = useUserStore()
    const searchString = ref('')
    const route = useRoute()

    const onSearchSubmit = (event: Event) => {
        const search = (event.target as HTMLFormElement).search.value
        navigateTo(`/products?search=${encodeURIComponent(search)}`)
    }
    const onAiSearch = () => {
        const prompt = (
            document.getElementById('top-search-form') as HTMLFormElement
        ).search.value
        navigateTo(`/products?search=${encodeURIComponent(prompt)}&type=ai`)
    }
    const aiModelOpen = ref(false)
</script>

<template>
    <!-- Navbar -->
    <nav class="pane-secondary p-4">
        <div class="container mx-auto flex justify-between items-center">
            <NuxtLink
                to="/"
                class="text-2xl font-bold text-primary-500 dark:text-primary-400"
                >Sale Smart</NuxtLink
            >
            <!-- theme toggle -->
            <div
                class="px-4 cursor-pointer hover:text-secondary-300 transition-colors relative group"
                @click="themeStore.toggleTheme()"
            >
                <SvgIcon
                    :icon="
                        themeStore.theme === 'auto'
                            ? mdiThemeLightDark
                            : themeStore.theme === 'dark'
                              ? mdiWeatherNight
                              : mdiWeatherSunny
                    "
                    class="inline-block"
                />
                <WidgetsTooltip position="bottom">Toggle Theme</WidgetsTooltip>
            </div>
            <div class="flex items-center grow">
                <!-- Search Input -->
                <form
                    v-if="route.name !== 'products'"
                    id="top-search-form"
                    class="relative flex items-center"
                    action="/products"
                    @submit.prevent="onSearchSubmit"
                >
                    <input
                        v-model="searchString"
                        type="text"
                        placeholder="Search products..."
                        class="input-primary rounded-l-lg p-2"
                        name="search"
                    />
                    <!-- Normal Search Button -->
                    <ButtonsIcon
                        :icon="mdiMagnify"
                        :rounded="false"
                        tooltip="Fast search"
                    />
                    <ButtonsIcon
                        :icon="mdiCreation"
                        type="button"
                        variant="ai"
                        class="rounded-r-lg"
                        :rounded="false"
                        tooltip="AI Search"
                        @click="onAiSearch"
                    />
                </form>
                <div class="grow"></div>
                <div class="flex gap-6">
                    <NuxtLink to="/" class="link-primary hover:underline"
                        >Home</NuxtLink
                    >
                    <NuxtLink
                        to="/categories"
                        class="link-primary hover:underline"
                        >Categories</NuxtLink
                    >
                    <NuxtLink
                        to="/products"
                        class="link-primary hover:underline"
                        >Products</NuxtLink
                    >
                    <template v-if="!userStore.user">
                        <NuxtLink
                            to="/register"
                            class="link-primary hover:underline"
                            >Register</NuxtLink
                        >
                        <NuxtLink
                            to="/login"
                            class="link-primary hover:underline"
                            >Login</NuxtLink
                        >
                    </template>
                    <template v-else>
                        <div class="flex gap-2">
                            <ButtonsShoppingCart />
                            <ButtonsNotifications />
                            <ClientOnly>
                                <NuxtLink
                                    class="block relative group label-primary"
                                >
                                    <SvgIcon
                                        class="inline-block"
                                        :icon="mdiAccount"
                                    />
                                    <ul
                                        class="absolute box-primary border rounded pane-primary right-0 top-full hidden group-hover:block text-sm shadow-md"
                                    >
                                        <li class="box-primary border-b">
                                            <NuxtLink
                                                to="/dashboard/profile"
                                                class="link-primary flex items-center w-full justify-end px-2 py-1.5"
                                            >
                                                Profile
                                                <SvgIcon
                                                    :icon="mdiAccountBadge"
                                                    size="sm"
                                                    class="ml-1.5"
                                                />
                                            </NuxtLink>
                                        </li>
                                        <li class="box-primary border-b">
                                            <NuxtLink
                                                to="/dashboard"
                                                class="link-primary flex items-center w-full justify-end px-2 py-1.5"
                                            >
                                                Dashboard
                                                <SvgIcon
                                                    :icon="mdiViewDashboard"
                                                    size="sm"
                                                    class="ml-1.5"
                                                />
                                            </NuxtLink>
                                        </li>
                                        <li>
                                            <div
                                                class="link-primary flex items-center w-full justify-end px-2 py-1.5 cursor-pointer"
                                                @click="userStore.logout()"
                                            >
                                                Logout
                                                <SvgIcon
                                                    :icon="mdiLogout"
                                                    size="sm"
                                                    class="ml-1.5"
                                                />
                                            </div>
                                        </li>
                                    </ul>
                                </NuxtLink>
                            </ClientOnly>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        <Teleport to="#teleports">
            <DialogsAIPrompt
                v-model="aiModelOpen"
                closable
                :default-prompt="searchString"
            />
        </Teleport>
    </nav>
</template>
