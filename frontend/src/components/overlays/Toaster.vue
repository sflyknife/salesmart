<script setup lang="ts">
    import {
        mdiAlertCircle,
        mdiCheckCircle,
        mdiClose,
        mdiInformationOutline,
    } from '@mdi/js'

    const messageStore = useMessageStore()
</script>
<template>
    <div
        class="fixed bottom-12 w-fit left-1/2 -translate-x-1/2 flex items-center flex-col-reverse z-50"
    >
        <TransitionsSlideUpGroup>
            <div
                v-for="message in messageStore.messages"
                :key="message.id"
                class="w-fit min-w-32 border shadow-md rounded p-2 m-2 flex items-center"
                :class="{
                    'bg-primary-200 border-primary-300 dark:bg-primary-800 dark:border-primary-600 text-primary-500 dark:text-primary-200':
                        message.type === 'success',
                    'bg-red-200 border-red-300 dark:bg-red-800 dark:border-red-600 text-red-500 dark:text-red-200':
                        message.type === 'error',
                    'bg-secondary-200 border-secondary-300 dark:bg-secondary-800 dark:border-secondary-600 text-secondary-500 dark:text-secondary-200':
                        message.type === 'info',
                    'bg-ai-200 border-ai-300 dark:bg-ai-800 dark:border-ai-600 text-ai-500 dark:text-ai-200':
                        message.type === 'ai',
                }"
            >
                <SvgIcon
                    class="mr-2"
                    :icon="
                        message.type === 'success'
                            ? mdiCheckCircle
                            : message.type === 'error'
                              ? mdiAlertCircle
                              : mdiInformationOutline
                    "
                />
                <div class="grow max-w-96">
                    {{ message.message }}
                </div>
                <SvgIcon
                    :icon="mdiClose"
                    class="rounded ml-8 cursor-pointer"
                    :class="{
                        'hover:bg-primary-300/50': message.type === 'success',
                        'hover:bg-red-300/50': message.type === 'error',
                        'hover:bg-secondary-300/50': message.type === 'info',
                    }"
                    @click="messageStore.close(message.id)"
                />
            </div>
        </TransitionsSlideUpGroup>
    </div>
</template>
