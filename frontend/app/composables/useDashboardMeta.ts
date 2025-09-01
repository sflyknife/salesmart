export interface DashboardMeta {
    title?: string | null
    icon?: string | null
}

type FuncType = (
    meta: DashboardMeta | null,
    shouldCache: boolean,
    path?: string,
) => void
export function useDashboardMeta(
    meta: DashboardMeta,
    shouldCache = true,
    pathName?: string,
    autoCleanup = true,
) {
    const setDashboardMeta = inject<FuncType>('setDashboardMeta')
    const route = useRoute()
    setDashboardMeta?.(meta, shouldCache, pathName)

    if (autoCleanup && shouldCache) {
        onBeforeUnmount(() => {
            setDashboardMeta?.(null, true, pathName || route.path)
        })
    }
    return {
        setDashboardMeta: (
            meta: DashboardMeta,
            shouldCache = true,
            pathName?: string,
        ) => {
            setDashboardMeta?.(meta, shouldCache, pathName)
        },
    }
}
