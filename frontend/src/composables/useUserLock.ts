import type { OperationResult } from '@urql/vue'

type MutationType = (args: {
    id: number
    input: {
        disabled: boolean
    }
}) => Promise<OperationResult>

export const useUserLock = (mutation: MutationType) => {
    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()
    const userStore = useUserStore()

    const onLockClick = (user: { id: number; disabled?: boolean }) => {
        if (userStore.user!.id === user.id) {
            messageStore.fireToastMessage({
                message: 'You cannot lock yourself',
                type: 'error',
            })
            return
        }
        const message = user.disabled
            ? 'Are you sure you want to unlock this user?'
            : 'Are you sure you want to lock this user?'

        confirmationStore.openConfirmation({
            title: 'Please Confirm',
            content: message,
            actionText: user.disabled ? 'Unlock' : 'Lock',
            variant: user.disabled ? 'primary' : 'warning',
            callback: async (close) => {
                confirmationStore.busy = true
                const result = await mutation({
                    id: user.id,
                    input: {
                        disabled: !user.disabled,
                    },
                }).finally(() => {
                    confirmationStore.busy = false
                })
                if (!result.error) {
                    messageStore.fireToastMessage({
                        message:
                            'User ' + (user.disabled ? 'unlocked' : 'locked'),
                        type: 'success',
                    })
                    close()
                } else {
                    const error = getErrorMessage(result)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to update user',
                        type: 'error',
                    })
                }
            },
        })
    }
    return { onLockClick }
}
