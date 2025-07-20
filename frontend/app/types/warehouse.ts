import type { AddressType } from './address'

export interface WarehouseDataType {
    title: string
    description: string
    phone: string
    image: { path: string }
    address: AddressType
}
