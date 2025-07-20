export const useQuantityInput = (
    initialValue: number,
    min: MaybeRef<number>,
    max: MaybeRef<number>,
) => {
    const value = ref(initialValue)

    const increase = () => {
        if (value.value < toValue(max)) {
            value.value++
        }
    }

    const decrease = () => {
        if (value.value > toValue(min)) {
            value.value--
        }
    }
    const canIncrease = computed(() => value.value < toValue(max))
    const canDecrease = computed(() => value.value > toValue(min))

    watch(value, (newValue) => {
        if (newValue < toValue(min)) {
            value.value = toValue(min)
        }
        if (newValue > toValue(max)) {
            value.value = toValue(max)
        }
    })

    return {
        value,
        increase,
        decrease,
        canIncrease,
        canDecrease,
    }
}
