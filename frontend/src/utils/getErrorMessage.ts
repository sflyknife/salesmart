import type { OperationResult } from '@urql/vue'

interface ErrorType {
    message: string
    fields?: Record<string, string>
}

export const getErrorMessage = (e: OperationResult) => {
    const gqlError = e.error?.graphQLErrors[0]

    const error: ErrorType = {
        message: gqlError?.message ?? 'An error occurred',
        fields: {},
    }

    const extensions = gqlError?.extensions
    if (extensions) {
        error.fields = (
            extensions as { fields: Record<string, string> } | undefined
        )?.fields
    }

    return error
}
