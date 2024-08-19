<script setup lang="ts">
    import { usePasswordUpdateMutation } from '~~/graphql/mutations/password-update.hook'
    import type { PasswordUpdateInput } from '~~/graphql/types'

    const { executeMutation, fetching } = usePasswordUpdateMutation()
    const messageStore = useMessageStore()

    const open = defineModel<boolean>()

    const onSubmit = async (updates: PasswordUpdateInput) => {
        const resp = await executeMutation({ input: updates })
        if (resp.data?.passwordUpdate) {
            open.value = false
            const { accessToken, refreshToken } = resp.data.passwordUpdate
            writeAccessToken(accessToken)
            writeRefreshToken(refreshToken)
            messageStore.fireToastMessage({
                message: 'Password updated',
                type: 'success',
            })
        } else {
            const error = getErrorMessage(resp)
            messageStore.fireToastMessage({
                message: error.message || 'Password update failed',
                type: 'error',
            })
        }
    }

    const onClose = (value: boolean) => {
        if (!fetching.value) {
            open.value = value
        }
    }
</script>
<template>
    <OverlaysDialog
        :model-value="open"
        title="Update Password"
        @update:model-value="onClose"
    >
        <FormsPasswordUpdate id="password-form" @submit="onSubmit" />
        <template #buttons>
            <ButtonsBase
                variant="secondary"
                class="mr-2"
                @click="onClose(false)"
                >Close</ButtonsBase
            >
            <ButtonsBase type="submit" form="password-form" :loading="fetching"
                >Update</ButtonsBase
            >
        </template>
    </OverlaysDialog>
</template>
