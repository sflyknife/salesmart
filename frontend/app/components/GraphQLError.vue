<script setup lang="ts">
    import type { CombinedError } from '@urql/vue'

    defineProps<{ errors: CombinedError; featureName?: string }>()
</script>
<template>
    <div>
        <span v-if="errors.networkError">
            Sorry, we are having network issues. Please try again later.
        </span>
        <template v-else-if="errors.graphQLErrors.length">
            <p v-for="(error, index) in errors.graphQLErrors" :key="index">
                <span v-if="error.message === 'Unauthenticated.'">
                    Please
                    <RouterLink to="/login" class="link-primary"
                        >log in</RouterLink
                    >
                    to use
                    <slot name="feature">{{
                        featureName || 'this feature'
                    }}</slot
                    >.</span
                >
                <span v-else>
                    {{ error.message }}
                </span>
            </p>
        </template>
        <slot />
    </div>
</template>
