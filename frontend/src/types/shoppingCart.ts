import type { Address } from '~~/graphql/types'

export interface CartItem {
    slug: string
    quantity: number
}

export interface ShoppingCart {
    items: CartItem[]
    shippingMethodId: number
    shippingAddress: Address
    billingAddress: Address
    firstName: string
    lastName: string
    email: string
    phone: string
}
