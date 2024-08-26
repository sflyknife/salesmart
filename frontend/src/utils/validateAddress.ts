import type { AddressType } from '~/types/address'

export const validateAddress = (address?: AddressType | null) => {
    if (!address) return false
    if (!address.address1) return false
    if (!address.city) return false
    if (!address.suburb) return false
    if (!address.postcode) return false
    return true
}
