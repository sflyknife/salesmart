export const useAssetUrl = (path: MaybeRef<string>) => {
    const getAssetUrl = useGetAssetUrl()

    return computed(() => {
        return getAssetUrl(toValue(path))
    })
}
