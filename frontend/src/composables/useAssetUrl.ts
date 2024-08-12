export const useAssetUrl = (path: MaybeRef<string>) => {
    const runtimeConfig = useRuntimeConfig()

    return computed(() => {
        return `${runtimeConfig.public.ASSET_URL_PREFIX}/${toValue(path)}`
    })
}
