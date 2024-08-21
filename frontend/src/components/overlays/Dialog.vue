<script setup lang="ts">
    defineProps<{
        title: string
        message?: string
        variant?: 'primary' | 'secondary'
    }>()

    const open = defineModel<boolean>({ default: false })
</script>
<template>
    <OverlaysModal :open="open">
        <div
            class="p-4 rounded-lg min-w-80 w-fit shadow-lg shadow-secondary-700/30"
            :class="{
                pane: !variant,
                'pane-primary': variant === 'primary',
                'pane-secondary': variant === 'secondary',
            }"
            @click.stop
        >
            <slot name="header">
                <h2 class="text-xl font-bold mb-4">
                    {{ title }}
                </h2>
            </slot>
            <slot>
                <div class="w-80 mb-4">
                    {{ message }}
                </div>
            </slot>
            <slot
                name="footer"
                class="flex flex-row"
                :open="open"
                :close="
                    () => {
                        open = false
                    }
                "
            >
                <div class="flex justify-end w-full">
                    <slot name="buttons" :close="() => (open = false)">
                        <ButtonsBase @click="open = false"> Close </ButtonsBase>
                        <slot name="primaryButton" @close="open = false" />
                    </slot>
                </div>
            </slot>
        </div>
    </OverlaysModal>
</template>
