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
    const userStore = useUserStore()
</script>

<template>
    <!-- Navbar -->
    <nav class="secondary-pane p-4">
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
                <div class="relative flex items-center">
                    <input
                        type="text"
                        placeholder="Search products..."
                        class="input-primary rounded-l-lg"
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
                        <a href="#" class="link-primary">
                            <SvgIcon class="inline-block" :icon="mdiCart" />
                        </a>
                        <a href="#" class="link-primary">
                            <SvgIcon class="inline-block" :icon="mdiAccount" />
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </nav>
</template>
