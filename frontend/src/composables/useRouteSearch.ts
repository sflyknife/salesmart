export const useRouteSearchParams = <T extends Record<string, string>>() => {
    const route = useRoute()
    const router = useRouter()

    return computed<T>({
        set(val: T) {
            router.push({ query: val })
        },
        get() {
            return route.query as T
        },
    })
}
