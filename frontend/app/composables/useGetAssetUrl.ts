export const useGetAssetUrl = () => {
    const runtimeConfig = useRuntimeConfig()
    return computed(() => (path: string) => {
        return `${runtimeConfig.public.ASSET_URL_PREFIX}/${path}`
    })
}
