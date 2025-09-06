<script lang="ts" setup>
    import type { RouteRecordNormalized } from 'vue-router'

    const userStore = useUserStore()
    const pageMeta = ref<DashboardMeta>({ icon: null, title: null })
    const pathMetaCache = shallowRef<Record<string, DashboardMeta | null>>({})
    const route = useRoute()

    const setBestMatchedMeta = (matched: RouteRecordNormalized[]) => {
        if (
            ![...matched].reverse().find((route) => {
                const meta = pathMetaCache.value[route.path as string]
                if (meta) {
                    pageMeta.value.icon = meta.icon
                    if (meta.title !== undefined) {
                        pageMeta.value.title = meta.title
                    }
                    return true
                }
                return false
            })
        ) {
            pageMeta.value.icon = null
            pageMeta.value.title = null
        }
    }
    provide(
        'setDashboardMeta',
        (meta: DashboardMeta | null, shouldCache = true, pathName?: string) => {
            const matchedRoutes = route.matched
            if (!pathName) {
                pathName = matchedRoutes.slice(-1)[0]?.path as string
            }
            if (!pathName) {
                return
            }

            if (shouldCache) {
                pathMetaCache.value = meta
                    ? {
                          ...pathMetaCache.value,
                          [pathName]: meta,
                      }
                    : Object.keys(pathMetaCache.value)
                          .filter((key) => key !== pathName)
                          .reduce<Record<string, DashboardMeta>>((acc, key) => {
                              const val = pathMetaCache.value[key]
                              if (val) {
                                  acc[key] = val
                              }
                              return acc
                          }, {})
            }
            if (meta) {
                if (meta.icon !== undefined) {
                    pageMeta.value.icon = meta.icon
                }
                if (meta.title !== undefined) {
                    pageMeta.value.title = meta.title
                }
            } else {
                pageMeta.value = {
                    icon: null,
                    title: null,
                }
                setBestMatchedMeta(route.matched)
            }
        },
    )

    definePageMeta({
        middleware: ['auth'],
        pageTransition: false,
    })

    const isCustomer = computed(() => userStore.user?.role?.key === 'customer')
    const canAdmin = computed(() =>
        ['admin', 'staff'].includes(userStore.user?.role?.key ?? ''),
    )
    const breadCrumbs = computed(() => {
        const menus = route.path
            .split('/')
            .filter((segment) => segment && Boolean(segment))
            .reduce<{ title: string; path: string }[]>((acc, segment) => {
                acc.push({
                    title: segment.charAt(0).toUpperCase() + segment.slice(1),
                    path: [acc[acc.length - 1]?.path ?? '', segment].join('/'),
                })
                return acc
            }, [])

        const current = menus.pop()?.title || 'Dashboard'
        return {
            menus,
            current,
        }
    })
    watch(
        () => route.matched,
        (matched) => {
            setBestMatchedMeta(matched)
        },
    )
</script>
<template>
    <div class="h-full pane pt-12">
        <div
            class="grid grid-cols-7 flex-grow container h-full mx-auto pb-32 gap-8"
        >
            <div class="h-full col-span-2 sticky top-0">
                <LazyCustomerDashboardMenu v-if="isCustomer" />
                <LazyAdminDashboardMenu v-if="canAdmin" />
            </div>
            <div class="col-span-5 h-full">
                <UiBreadcrumb
                    v-if="breadCrumbs.menus.length"
                    :menus="breadCrumbs.menus"
                    :current="breadCrumbs.current"
                    class="pb-4"
                />
                <AdminDashboardTitle class="flex items-center">
                    <div class="grow">
                        <div id="dashboard-title-prepend"></div>
                        <SvgIcon
                            v-if="pageMeta.icon"
                            :icon="pageMeta.icon"
                            class="inline-block"
                            size="fit"
                        />
                        {{ pageMeta.title ?? breadCrumbs.current }}
                    </div>
                    <div id="dashboard-title-append"></div>
                </AdminDashboardTitle>
                <NuxtPage /><!-- Todo, use NuxtPage -->
            </div>
        </div>
    </div>
</template>
