<script setup lang="ts">
    import { mdiCheckboxBlankOutline, mdiCheckboxMarkedOutline } from '@mdi/js'

    defineProps<{
        name?: string
        id?: string
        variant?: 'primary' | 'secondary' | 'ai' | 'error'
        value?: string
    }>()
    const checked = defineModel<boolean>({ default: false })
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
        @click.prevent.stop="checked = !checked"
    >
        <input
            :id="id"
            :checked="checked"
            :value="value"
            type="checkbox"
            :name="name"
            class="pointer-events-none invisible absolute"
            @mousedown.prevent.stop
        />
        <SvgIcon
            class="inline-block h-6 w-6 leading-none"
            :icon="checked ? mdiCheckboxMarkedOutline : mdiCheckboxBlankOutline"
        />
        <slot />
    </span>
</template>
