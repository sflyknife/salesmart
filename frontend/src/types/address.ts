export interface AddressType {
    title: string
    address1: string
    address2?: string | null
    isPublic?: boolean
    city: string
    suburb: string
    region?: string | null
    phone?: string
    postcode: string
}
