import type { CartItemType } from '~/types/shoppingCart'

export const useShoppingCartStore = defineStore('shopping-cart-store', () => {
    const cartItems = shallowRef<CartItemType[]>([])

    const items = computed({
        set: (value: CartItemType[]) => {
            if (!import.meta.client) {
                return
            }
            cartItems.value = value
            const json = JSON.stringify(value)
            window?.localStorage?.setItem('shopping-cart-items', json)
        },
        get() {
            return cartItems.value
        },
    })

    const newAddedItems = shallowRef<CartItemType[]>([])

    const addItem = (slug: string, quantity: number) => {
        const existing = items.value.find((item) => item.slug === slug)
        if (existing) {
            existing.quantity += quantity
        } else {
            items.value.push({ slug, quantity })
        }
        const newItem = { slug, quantity }
        newAddedItems.value = [...newAddedItems.value, newItem]
        items.value = [...items.value]

        setTimeout(() => {
            removeNewItem(newItem)
        }, 5000)
    }

    const itemCount = computed(() => {
        return items.value.reduce((acc, item) => acc + item.quantity, 0)
    })

    const removeNewItem = (item: CartItemType) => {
        newAddedItems.value = newAddedItems.value.filter((i) => i === item)
    }
    onMounted(() => {
        if (!import.meta.client) {
            return
        }
        cartItems.value = JSON.parse(
            window?.localStorage?.getItem('shopping-cart-items') || '[]',
        )
    })

    return {
        items,
        addItem,
        itemCount,
        newAddedItems,
        removeNewItem,
    }
})
