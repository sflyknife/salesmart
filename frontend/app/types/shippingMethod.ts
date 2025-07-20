export interface ShippingMethodDataType {
    title: string
    description: string
    price: number
    minTotal?: number | null
    maxWeight?: number | null
    maxDistance?: number | null
}
