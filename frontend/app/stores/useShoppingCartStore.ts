import type { AddressType } from '~/types/address'
import type { CartItemType } from '~/types/shoppingCart'

export const useShoppingCartStore = defineStore('shopping-cart-store', () => {
    const cartItems = ref<CartItemType[]>([])
    const userStore = useUserStore()

    const shippingMethod = ref<{
        id: number
        price: number
        title: string
        description: string
    } | null>(null)

    const shippingAddress = ref<AddressType | null>()
    const billingAddress = ref<AddressType | null>()

    const contact = ref<{
        name: string
        email: string
        phone: string
    }>({
        name: `${userStore.user?.firstName} ${userStore.user?.lastName}`,
        email: userStore.user?.email || '',
        phone: userStore.user?.profile?.phone || '',
    })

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
        newAddedItems.value = newAddedItems.value.filter(
            (i) => i.slug === item.slug,
        )
    }
    const reset = () => {
        items.value = []
        shippingMethod.value = null
    }

    onMounted(() => {
        if (!import.meta.client) {
            return
        }
        const items = JSON.parse(
            window?.localStorage?.getItem('shopping-cart-items') || '[]',
        )
        const map = new Map<string, CartItemType>()
        // Deduplicate items
        items.forEach((item: CartItemType) => {
            map.set(item.slug, item)
        })
        cartItems.value = Array.from(map.values())
        window.localStorage?.setItem(
            'shopping-cart-items',
            JSON.stringify(items),
        )
    })

    watch(
        () => userStore.user,
        () => {
            if (!userStore.user) {
                contact.value = {
                    name: '',
                    email: '',
                    phone: '',
                }
                return
            }
            contact.value = {
                name: `${userStore.user.firstName} ${userStore.user.lastName}`,
                email: userStore.user.email,
                phone: userStore.user.profile?.phone || '',
            }
        },
    )

    return {
        items,
        addItem,
        itemCount,
        newAddedItems,
        removeNewItem,
        shippingMethod,
        shippingAddress,
        billingAddress,
        contact,
        reset,
    }
})
