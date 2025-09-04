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
    meta: Omit<DashboardMeta, 'title'> & {
        title?: MaybeRef<DashboardMeta['title']>
    },
    shouldCache = true,
    pathName?: string,
    autoCleanup = true,
) {
    const setDashboardMeta = inject<FuncType>('setDashboardMeta')
    const route = useRoute()
    setDashboardMeta?.(
        {
            icon: meta.icon || null,
            title: meta.title ? toValue(meta.title) : meta.title,
        },
        shouldCache,
        pathName,
    )

    if (autoCleanup && shouldCache) {
        onBeforeUnmount(() => {
            setDashboardMeta?.(null, true, pathName || route.path)
        })
    }
    if (isRef(meta.title)) {
        watch(
            meta.title,
            (val) => {
                console.log('title Changes???', val)
                setDashboardMeta?.(
                    { ...meta, title: val },
                    shouldCache,
                    pathName,
                )
            },
            {
                flush: 'post',
            },
        )
    }
    return {
        setDashboardMeta: (
            meta: DashboardMeta,
            shouldCache = true,
            pathName?: string,
        ) => {
            setDashboardMeta?.(
                {
                    icon: meta.icon || null,
                    title: meta.title ? toValue(meta.title) : meta.title,
                },
                shouldCache,
                pathName,
            )
        },
    }
}
