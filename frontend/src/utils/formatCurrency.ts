export const formatCurrency = (price: number) => {
    return new Intl.NumberFormat('en-NZ', {
        style: 'currency',
        currency: 'NZD',
    }).format(price / 100)
}
