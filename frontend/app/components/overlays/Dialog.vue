<script setup lang="ts">
    import { mdiClose } from '@mdi/js'

    defineProps<{
        title: string
        message?: string
        variant?: 'primary' | 'secondary' | 'ai'
        closable?: boolean
    }>()

    const open = defineModel<boolean>({ default: false })
    const close = () => {
        open.value = false
    }
</script>
<template>
    <OverlaysModal :open="open">
        <div
            class="p-2 md:p-4 rounded-lg min-w-80 w-fit shadow-lg shadow-secondary-700/30"
            :class="{
                pane: !variant,
                'pane-primary': variant === 'primary',
                'pane-secondary': variant === 'secondary',
                'pane-ai': variant === 'ai',
                relative: closable,
            }"
            @click.stop
        >
            <slot name="header">
                <h2
                    class="p-2 md:p-0 text-xl font-bold mb-2 md:mb-4 flex justify-between items-center"
                >
                    <span>
                        {{ title }}
                    </span>
                    <span>
                        <SvgIcon
                            v-if="closable"
                            class="absolute top-2 right-2 block hover:text-primary-500 cursor-pointer"
                            :icon="mdiClose"
                            @click="close"
                        />
                    </span>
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
                :close="close"
            >
                <div class="flex justify-end w-full">
                    <slot name="buttons" :close="close">
                        <ButtonsBase @click="close"> Close </ButtonsBase>
                        <slot name="primaryButton" @close="close" />
                    </slot>
                </div>
            </slot>
        </div>
    </OverlaysModal>
</template>
