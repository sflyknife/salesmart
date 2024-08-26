import { defineStore } from 'pinia'

export const useThemeStore = defineStore('theme-store', () => {
    const theme = useCookie<'dark' | 'light' | 'auto'>('theme-store', {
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
    const colors = computed(() => {
        return {
            primary: isDarkModeOn.value ? '#61C035' : '#43AC1E',
            backgroundPrimary: isDarkModeOn.value ? '#307911' : '#FFFFFF',
            textPrimary: isDarkModeOn.value ? '#D7EFC2' : '#255F0C',
            textError: isDarkModeOn.value ? '#b91c1c' : '#ef4444',
        }
    })
    return {
        theme,
        isDarkModeOn,
        toggleTheme,
        colors,
    }
})
