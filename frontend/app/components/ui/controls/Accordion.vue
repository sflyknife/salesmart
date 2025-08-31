<script setup lang="ts">
    import { mdiChevronDown } from '@mdi/js'

    const props = defineProps<{
        label: string
        defaultExpanded?: boolean
        headerClass?: string
        contentClass?: string
    }>()
    const expanded = defineModel<boolean>()
    if (props.defaultExpanded === true) {
        expanded.value = true
    }
</script>
<template>
    <div>
        <div
            class="flex items-center justify-between cursor-pointer"
            :class="headerClass"
            @click="expanded = !expanded"
        >
            <slot name="label" :label="label" :expanded="expanded">
                <div class="flex-grow">
                    {{ label }}
                </div>
            </slot>
            <slot name="toggle" :label="label" :expanded="expanded">
                <SvgIcon
                    :icon="mdiChevronDown"
                    class="transition-transform duration-300"
                    :class="{ 'rotate-180': expanded }"
                />
            </slot>
        </div>
        <div
            class="grid overflow-hidden transition-all duration-300"
            :class="{
                'grid-rows-[0fr] py-0': !expanded,
                'grid-rows-[1fr] py-2': expanded,
            }"
        >
            <div
                class="min-h-0 grid gap-4"
                :class="[
                    expanded
                        ? ['visible', contentClass].filter(Boolean).join(' ')
                        : 'invisible',
                ]"
            >
                <slot :expanded="expanded" :label="label" />
            </div>
        </div>
    </div>
</template>
