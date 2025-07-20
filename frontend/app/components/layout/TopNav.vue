<script setup lang="ts">
    import {
        mdiAccount,
        mdiAccountBadge,
        mdiAppsBox,
        mdiCreation,
        mdiHome,
        mdiListBox,
        mdiLogin,
        mdiLogout,
        mdiMagnify,
        mdiMenu,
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
    const menuOpen = ref(false)
    const menuItemClass =
        'lg:link-primary hover:underline flex items-center gap-2 ' +
        'border-b-primary-100 dark:border-b-primary-600/80 border-b lg:border-b-0 last:border-b-0 py-2 lg:py-0'
</script>

<template>
    <!-- Navbar -->
    <nav class="pane-secondary p-4">
        <div
            class="container mx-auto flex justify-between items-center flex-wrap lg:flex-nowrap"
        >
            <NuxtLink
                to="/"
                class="text-2xl font-bold text-primary-500 dark:text-primary-400"
                >Sale Smart</NuxtLink
            >
            <!-- theme toggle -->
            <div
                class="px-4 cursor-pointer hover:text-secondary-300 transition-colors relative group ml-auto lg:ml-0"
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
            <div class="btn-group lg:hidden">
                <ButtonsIcon
                    variant="secondary"
                    :icon="mdiMagnify"
                    @click="navigateTo('/products')"
                />
                <ButtonsIcon :icon="mdiMenu" @click="menuOpen = !menuOpen" />
            </div>
            <div class="flex items-center grow basis-full lg:basis-auto">
                <!-- Search Input -->
                <form
                    v-if="route.name !== 'products'"
                    id="top-search-form"
                    class="relative lg:flex items-center hidden"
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
                <div class="grow hidden lg:block"></div>
                <div
                    :class="[
                        'lg:flex gap-6 pane-primary lg:w-fit lg:bg-transparent lg:dark:bg-transparent px-2 lg:px-0 rounded-md lg:rounded-none mt-2',
                        menuOpen ? 'block w-full' : 'hidden',
                    ]"
                    @click.stop="menuOpen = false"
                >
                    <NuxtLink to="/" :class="menuItemClass">
                        <SvgIcon :icon="mdiHome" class="lg:hidden" />
                        Home
                    </NuxtLink>
                    <NuxtLink to="/categories" :class="menuItemClass">
                        <SvgIcon :icon="mdiListBox" class="lg:hidden" />
                        Categories
                    </NuxtLink>
                    <NuxtLink to="/products" :class="menuItemClass">
                        <SvgIcon :icon="mdiAppsBox" class="lg:hidden" />
                        Products
                    </NuxtLink>
                    <template v-if="!userStore.user">
                        <NuxtLink to="/register" :class="menuItemClass">
                            <SvgIcon :icon="mdiAccount" class="lg:hidden" />
                            Register
                        </NuxtLink>
                        <NuxtLink to="/login" :class="menuItemClass">
                            <SvgIcon :icon="mdiLogin" class="lg:hidden" />
                            Login
                        </NuxtLink>
                    </template>
                    <template v-else>
                        <div class="flex gap-2 flex-col lg:flex-row">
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
