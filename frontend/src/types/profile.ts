import type { Address } from '~~/graphql/types'

export interface BaseProfileDataType {
    firstName: string
    lastName: string
    email: string
    phone?: string | null
}

export interface CustomerProfileDataType extends BaseProfileDataType {
    shippingAddress?: Address | null
    billingAddress?: Address | null
}

export interface StaffProfileDataType extends BaseProfileDataType {
    role: {
        key: string
        title: string
        permissions: {
            key: string
            title: string
        }[]
    }
}
