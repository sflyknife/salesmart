<script setup lang="ts">
    withDefaults(
        defineProps<{
            open: boolean
            backdrop?: boolean
        }>(),
        {
            backdrop: true,
        },
    )
</script>
<template>
    <TransitionsFadeInOut>
        <div
            v-if="open"
            class="fixed inset-0 flex items-center justify-center"
            :class="{
                'bg-black bg-opacity-30': backdrop,
            }"
        >
            <slot />
        </div>
    </TransitionsFadeInOut>
</template>
