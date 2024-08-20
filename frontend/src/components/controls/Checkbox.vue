<script setup lang="ts">
    import { mdiCheckboxBlankOutline, mdiCheckboxMarkedOutline } from '@mdi/js'

    defineProps<{
        name?: string
        id?: string
        variant?: 'primary' | 'secondary' | 'ai' | 'error'
    }>()
    const checked = defineModel<boolean>()
</script>
<template>
    <span
        class="inline-block overflow-hidden"
        :class="{
            'label-primary': variant === 'primary' || !variant,
            'label-secondary': variant === 'secondary',
            'label-ai': variant === 'ai',
            'label-error': variant === 'error',
        }"
        @click="checked = !checked"
    >
        <input
            :id="id"
            v-model="checked"
            type="checkbox"
            :name="name"
            class="invisible absolute"
            @mousedown.prevent.stop
        />
        <SvgIcon
            class="inline-block leading-none w-6 h-6"
            :icon="checked ? mdiCheckboxMarkedOutline : mdiCheckboxBlankOutline"
        />
        <slot />
    </span>
</template>
