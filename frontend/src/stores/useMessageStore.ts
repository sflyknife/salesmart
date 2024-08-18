interface MessageType {
    id: string
    type: 'success' | 'error' | 'info' | 'ai'
    message: string
    autoClose?: number | false
}
export const useMessageStore = defineStore('message-store', () => {
    const messages = shallowRef<MessageType[]>([])

    const fireToastMessage = (message: string | Omit<MessageType, 'id'>) => {
        const messageId = Math.random().toString(16) + Date.now().toString(16)
        let entry: MessageType

        if (typeof message === 'string') {
            entry = { type: 'info', message, id: messageId }
        } else {
            entry = { ...message, id: messageId }
        }

        if (entry.autoClose !== false) {
            const autoClose = entry.autoClose || 5000

            setTimeout(() => {
                messages.value = messages.value.filter((m) => m !== entry)
            }, autoClose)
        }
        messages.value = [...messages.value, entry]
        return messageId
    }

    const close = (id: string | MessageType) => {
        const messageId = typeof id === 'string' ? id : id.id
        messages.value = messages.value.filter((m) => m.id !== messageId)
    }

    return {
        messages,
        fireToastMessage,
        close,
    }
})
