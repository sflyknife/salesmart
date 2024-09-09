export type OrderStatusType =
    | 'pending'
    | 'processing'
    | 'dispatched'
    | 'delivered'
    | 'declined'
    | 'cancelled'

export interface OrderReturnItem {
    id: number
    quantity: number
    price: number
    salePrice?: number | null
    snapshot: {
        product: {
            title: string
            primaryImage?: {
                path: string
            } | null
        }
    }
}
