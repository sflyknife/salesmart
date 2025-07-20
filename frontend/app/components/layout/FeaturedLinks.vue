<script lang="ts" setup>
    const dialogOpen = ref(false)
</script>
<template>
    <!-- Promotion Blocks -->
    <section class="pane-secondary lg:pane-ai py-8 md:py-12 lg:py-20">
        <div
            class="container mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8"
        >
            <div
                class="bg-primary-500 dark:bg-primary-400 p-6 md:rounded lg:rounded-lg text-white text-center shadow-lg transform hover:-translate-y-2 transition-transform"
            >
                <h3 class="text-2xl font-bold">Exclusive Deals</h3>
                <p class="mt-4">
                    Get access to exclusive AI-powered deals tailored just for
                    you.
                </p>
                <ButtonsBase
                    variant="secondary"
                    class="mt-4 rounded-full"
                    @click="dialogOpen = true"
                >
                    Learn More</ButtonsBase
                >
            </div>
            <div
                class="bg-ai-500 dark:bg-ai-400 p-6 md:rounded lg:rounded-lg text-white text-center shadow-lg transform hover:-translate-y-2 transition-transform"
            >
                <h3 class="text-2xl font-bold">AI Recommendations</h3>
                <p class="mt-4">
                    Experience shopping with personalized AI recommendations.
                </p>
                <NuxtLink
                    to="/products"
                    class="mt-6 inline-block bg-primary-500 text-secondary-50 dark:bg-primary-400 py-2 px-6 rounded-full hover:bg-primary-600 dark:hover:bg-primary-500"
                    >Discover Now</NuxtLink
                >
            </div>
            <div
                class="bg-secondary-700 dark:bg-secondary-600 p-6 md:rounded lg:rounded-lg text-white text-center shadow-lg transform hover:-translate-y-2 transition-transform"
            >
                <h3 class="text-2xl font-bold">24/7 Support</h3>
                <p class="mt-4">
                    Our AI assistant is here to help you anytime, anywhere.
                </p>
                <ButtonsBase
                    variant="ai"
                    class="mt-4 rounded-full"
                    :rounded="false"
                    @click="dialogOpen = true"
                >
                    Get Help
                </ButtonsBase>
            </div>
        </div>
        <OverlaysDialog
            v-model="dialogOpen"
            title="Coming soon"
            variant="secondary"
        >
            <p class="text-center mb-8">
                This feature is coming soon. Stay tuned for updates!
            </p>
        </OverlaysDialog>
    </section>
</template>
