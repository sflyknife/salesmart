<script setup lang="ts">
    import {
        mdiAccount,
        mdiCart,
        mdiCreation,
        mdiMagnify,
        mdiThemeLightDark,
        mdiWeatherNight,
        mdiWeatherSunny,
    } from '@mdi/js'
    import SvgIcon from '../SvgIcon.vue'
    const themeStore = useThemeStore()
</script>

<template>
    <!-- Navbar -->
    <nav class="secondary-pane p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a
                href="#"
                class="text-2xl font-bold text-primary-500 dark:text-primary-400"
                >Sale Smart</a
            >
            <!-- theme toggle -->
            <div class="px-4" @click="themeStore.toggleTheme()">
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
                <div class="relative flex items-center">
                    <input
                        type="text"
                        placeholder="Search products..."
                        class="bg-white dark:bg-secondary-700 text-secondary-900 dark:text-secondary-100 placeholder-secondary-500 dark:placeholder-secondary-300 border border-secondary-300 dark:border-secondary-600 rounded-l-lg py-2 px-4 focus:outline-none focus:border-ai-500 dark:focus:border-ai-400 focus:ring focus:ring-ai-200 dark:focus:ring-ai-700 focus:ring-opacity-50"
                    />
                    <!-- Normal Search Button -->
                    <button class="button-primary px-3 py-2">
                        <SvgIcon :icon="mdiMagnify" />
                    </button>
                    <button class="button-ai px-3 py-2 rounded-r-lg">
                        <SvgIcon :icon="mdiCreation" />
                    </button>
                </div>
                <div class="grow"></div>
                <div class="flex gap-6">
                    <a href="#" class="link-primary hover:underline">Home</a>
                    <a href="#" class="link-primary hover:underline"
                        >Categories</a
                    >
                    <NuxtLink
                        to="/register"
                        class="link-primary hover:underline"
                        >Register</NuxtLink
                    >
                    <NuxtLink to="/login" class="link-primary hover:underline"
                        >Login</NuxtLink
                    >
                    <a href="#" class="link-primary">
                        <SvgIcon class="inline-block" :icon="mdiCart" />
                    </a>
                    <a href="#" class="link-primary">
                        <SvgIcon class="inline-block" :icon="mdiAccount" />
                    </a>
                </div>
            </div>
        </div>
    </nav>
</template>
