<script setup lang="ts">
    import {
        mdiAccount,
        mdiCreation,
        mdiMagnify,
        mdiThemeLightDark,
        mdiWeatherNight,
        mdiWeatherSunny,
    } from '@mdi/js'
    import SvgIcon from '../SvgIcon.vue'
    const themeStore = useThemeStore()
    const userStore = useUserStore()
    const searchString = ref('')
    const onSearchSubmit = (event: Event) => {
        const search = (event.target as HTMLFormElement).search.value
        navigateTo(`/products?search=${encodeURIComponent(search)}`)
    }
    const onAiSearch = () => {
        const prompt = (
            document.getElementById('top-search-form') as HTMLFormElement
        ).search.value
        navigateTo(`/products?ai-search=${encodeURIComponent(prompt)}`)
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
                class="px-4 cursor-pointer hover:text-secondary-300 transition-colors"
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
            </div>
            <div class="flex items-center grow">
                <!-- Search Input -->
                <form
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
                    <button class="button-primary px-3 py-2">
                        <SvgIcon :icon="mdiMagnify" />
                    </button>
                    <button
                        class="button-ai px-3 py-2 rounded-r-lg"
                        type="button"
                        @click="onAiSearch"
                    >
                        <SvgIcon :icon="mdiCreation" />
                    </button>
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
                            <NuxtLink to="/dashboard" class="link-primary">
                                <SvgIcon
                                    class="inline-block"
                                    :icon="mdiAccount"
                                />
                            </NuxtLink>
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
