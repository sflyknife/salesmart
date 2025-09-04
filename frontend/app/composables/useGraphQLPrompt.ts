import type { OperationResult } from '@urql/vue'

export function useGraphQLPrompt() {
    const confirmationStore = useConfirmationStore()
    const messageStore = useMessageStore()

    const action = (
        confirmation: Pick<
            ConfirmationType,
            'title' | 'content' | 'variant' | 'actionText'
        >,
        operation: () => Promise<OperationResult>,
        feedback: { success: string; error: string },
    ) => {
        confirmationStore.openConfirmation({
            ...confirmation,
            callback(close) {
                confirmationStore.busy = true
                operation()
                    .then((resp) => {
                        messageStore.fireGraphQLResult(resp, feedback.success)
                        close()
                    })
                    .catch((e) => {
                        messageStore.fireGraphQLError(e)
                    })
                    .finally(() => {
                        confirmationStore.busy = false
                    })
            },
        })
    }

    const promptDelete = (
        type: string,
        objectName: string,
        operation: () => Promise<OperationResult>,
    ) => {
        action(
            {
                title: `Delete ${type}`,
                content: `Are you sure you want to delete ${objectName}?`,
                variant: 'danger',
                actionText: 'Delete',
            },
            operation,
            {
                success: `${type} deleted`,
                error: `Error deleting ${type}`,
            },
        )
    }

    return {
        prompt: action,
        promptDelete,
    }
}
