export interface ConfirmationType {
    title: string
    content: string
    variant?: 'primary' | 'secondary' | 'danger' | 'ai' | 'warning'
    actionText?: string
    callback: (close: () => void) => void
}
export const useConfirmationStore = defineStore('confirmation-store', () => {
    const open = ref(false)
    const confirmation = shallowRef<ConfirmationType>()
    const busy = ref(false)

    const openConfirmation = (options: ConfirmationType) => {
        confirmation.value = options
        busy.value = false
        open.value = true
    }

    const close = () => {
        open.value = false
        confirmation.value = undefined
        busy.value = false
    }

    return {
        open,
        confirmation,
        busy,
        openConfirmation,
        close,
    }
})
