import { defineStore } from 'pinia'

export const useThemeStore = defineStore('theme-store', () => {
    const theme = ref<'dark' | 'light' | 'auto'>('auto')
    const media = matchMedia('(prefers-color-scheme: dark)')

    const isDarkModeOn = ref(media.matches)

    useHead({
        bodyAttrs: {
            class: computed(() =>
                theme.value === 'dark'
                    ? 'dark'
                    : theme.value === 'light'
                      ? 'light'
                      : '',
            ),
        },
    })
    const onMediaChange = () => {
        isDarkModeOn.value = media.matches
    }
    media.addEventListener('change', onMediaChange)

    onBeforeUnmount(() => {
        media.removeEventListener('change', onMediaChange)
    })

    return {
        theme,
        isDarkModeOn: readonly(isDarkModeOn),
    }
})
