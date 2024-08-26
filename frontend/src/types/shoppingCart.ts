import type { Address } from '~~/graphql/types'

export interface CartItemType {
    slug: string
    quantity: number
}

export interface ShoppingCartType {
    items: CartItemType[]
    shippingMethodId: number
    shippingAddress: Address
    billingAddress: Address
    firstName: string
    lastName: string
    email: string
    phone: string
}

export interface CartItemWithProductType extends CartItemType {
    product: {
        id: number
        slug: string
        title: string
        price: number
        salePrice: number
        onSale: boolean
        primaryImage?: {
            path: string
        } | null
    }
}
