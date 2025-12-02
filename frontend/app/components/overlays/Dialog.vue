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
            class="w-fit min-w-80 rounded-lg p-2 shadow-lg shadow-secondary-700/30 md:p-4"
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
                    class="mb-2 flex items-center justify-between p-2 text-xl font-bold md:mb-4 md:p-0"
                >
                    <span>
                        {{ title }}
                    </span>
                    <span>
                        <SvgIcon
                            v-if="closable"
                            class="absolute right-2 top-2 block cursor-pointer hover:text-primary-500"
                            :icon="mdiClose"
                            @click="close"
                        />
                    </span>
                </h2>
            </slot>
            <slot>
                <div class="mb-4 w-80">
                    {{ message }}
                </div>
            </slot>
            <slot
                name="footer"
                class="flex flex-row"
                :open="open"
                :close="close"
            >
                <div class="flex w-full justify-end">
                    <slot name="buttons" :close="close">
                        <ButtonsBase @click="close"> Close </ButtonsBase>
                        <slot name="primaryButton" @close="close" />
                    </slot>
                </div>
            </slot>
        </div>
    </OverlaysModal>
</template>
