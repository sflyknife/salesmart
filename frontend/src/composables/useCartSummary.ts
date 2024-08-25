import type { CartItemWithProductType } from '~/types/shoppingCart'
import { useProductsQuery } from '~~/graphql/queries/products.hook'

export const useCartSummary = () => {
    const shoppingCartStore = useShoppingCartStore()
    const userStore = useUserStore()
    const { data, fetching, pause, resume } = useProductsQuery({
        variables: {
            page: 1,
            first: computed(() => shoppingCartStore.items.length),
            input: computed(() => ({
                slugs: shoppingCartStore.items.map((item) => item.slug),
            })),
        },
        pause: !shoppingCartStore.items.length,
    })

    const conbimedCartItems = computed<CartItemWithProductType[]>(() => {
        return (
            (data.value?.products.data
                .map((product) => {
                    const cartItem = shoppingCartStore.items.find(
                        (item) => item.slug === product.slug,
                    )
                    if (!cartItem) return null
                    return {
                        product,
                        ...cartItem,
                    }
                })
                .filter(Boolean) as CartItemWithProductType[]) || []
        )
    })
    const summary = computed(() => {
        const total = conbimedCartItems.value.reduce(
            (acc, item) =>
                acc +
                (item.product.onSale && item.product.salePrice
                    ? item.product.salePrice
                    : item.product.price) *
                    item.quantity,
            0,
        )
        const gst = total * 0.15
        const shipping = shoppingCartStore.shippingMethod?.price || 0
        return {
            total,
            gst,
            shipping,
            grandTotal: total + gst + shipping,
        }
    })
    watch(
        () => shoppingCartStore.items,
        (items) => {
            if (items.length) {
                resume()
            } else {
                pause()
            }
        },
    )
    const validate = () => {
        if (!shoppingCartStore.shippingMethod) {
            return 'Please select a shipping method'
        }
        if (!shoppingCartStore.items.length) {
            return 'Please add some items to your cart'
        }
        if (
            !shoppingCartStore.contact.email ||
            !shoppingCartStore.contact.name ||
            !shoppingCartStore.contact.phone
        ) {
            return 'Please provide your contact details'
        }
        if (
            !userStore.user?.profile?.shippingAddress &&
            !validateAddress(shoppingCartStore.shippingAddress)
        ) {
            return 'Please provide a shipping address'
        }
        if (
            !userStore.user?.profile?.billingAddress &&
            !validateAddress(shoppingCartStore.billingAddress)
        ) {
            return 'Please provide a billing address'
        }
        return null
    }

    const fullfilled = computed(() => {
        return validate() === null
    })
    return {
        conbimedCartItems,
        summary,
        fetching,
        fullfilled,
        validate,
    }
}
