export const useRoutePaginator = (urlParam = 'page') => {
    const route = useRoute()
    const router = useRouter()
    const routePage = (route.query[urlParam] as string) ?? '1'

    const currentPage = ref(parseInt(routePage) || 1)

    watch(
        () => route.query['page'],
        () => {
            const page = parseInt(route.query[urlParam] as string) || 1
            currentPage.value = page
        },
    )

    return computed<number>({
        set(val: number) {
            router.push({ query: { ...route.query, [urlParam]: val } })
        },
        get() {
            return currentPage.value
        },
    })
}
