import { defineStore } from 'pinia'

export const useThemeStore = defineStore('theme-store', () => {
    const theme = useCookie<'dark' | 'light' | 'auto'>('theme-store-theme', {
        default: () => 'auto',
    })
    const isPreferredDark = useMediaQuery('(prefers-color-scheme: dark)')

    const isDarkModeOn = computed(
        () =>
            theme.value === 'dark' ||
            (theme.value === 'auto' && isPreferredDark.value),
    )

    useHead({
        htmlAttrs: {
            class: computed(() =>
                theme.value === 'auto'
                    ? isPreferredDark.value
                        ? 'dark'
                        : 'light'
                    : theme.value === 'light'
                      ? 'light'
                      : 'dark',
            ),
        },
    })

    const toggleTheme = () => {
        theme.value =
            theme.value === 'auto'
                ? isPreferredDark.value
                    ? 'light'
                    : 'dark'
                : theme.value === 'dark'
                  ? isPreferredDark.value
                      ? 'auto'
                      : 'light'
                  : isPreferredDark.value
                    ? 'auto'
                    : 'dark'
    }
    return {
        theme,
        isDarkModeOn,
        toggleTheme,
    }
})
