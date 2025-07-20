export const useAssetUrl = (path: MaybeRef<string>) => {
    const getAssetUrl = useGetAssetUrl()

    return computed(() => {
        const func = toValue(getAssetUrl)
        return func(toValue(path))
    })
}
